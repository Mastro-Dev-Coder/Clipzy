<?php

namespace App\Http\Controllers;

use App\Models\ConversationTheme;
use App\Models\Message;
use App\Models\MessageReaction;
use App\Models\MessageRequest;
use App\Models\Notification;
use App\Models\User;
use App\Models\Video;
use App\Support\ChatSkins;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MessageController extends Controller
{
    private function messageWith(): array
    {
        return [
            'sender',
            'recipient',
            'reel.user',
            'story.user',
            'story.slides',
            'reactions.user',
            'replyTo',
        ];
    }
    public function index()
    {
        $viewerId = Auth::id();

        $conversations = Message::query()
            ->where(fn ($q) => $q->where('sender_id', $viewerId)->orWhere('recipient_id', $viewerId))
            ->with(['sender', 'recipient'])
            ->latest('created_at')
            ->get()
            ->groupBy(function (Message $message) use ($viewerId) {
                $otherId = $message->sender_id === $viewerId ? $message->recipient_id : $message->sender_id;
                return min($viewerId, $otherId).'-'.max($viewerId, $otherId);
            })
            ->map(fn ($group) => $group->first())
            ->sortByDesc('created_at')
            ->values();

        $requests = MessageRequest::query()
            ->where('recipient_id', $viewerId)
            ->where('status', 'pending')
            ->with('requester')
            ->latest('updated_at')
            ->get();

        $unreadCount = Message::where('recipient_id', $viewerId)
            ->where('is_read', false)
            ->count();

        return view('messages.index', [
            'conversations' => $conversations,
            'requests' => $requests,
            'unreadCount' => $unreadCount,
        ]);
    }

    public function show(User $user)
    {
        abort_if(Auth::id() === $user->id, 403);

        $viewer = Auth::user();
        [$canMessage, $status] = $this->resolveMessagingStatus($viewer, $user);

        $messages = collect();
        $unreadCount = 0;
        $firstUnreadId = null;
        if ($canMessage || in_array($status, ['pending_request', 'awaiting_acceptance'], true)) {
            $unread = Message::query()
                ->where('recipient_id', Auth::id())
                ->where('sender_id', $user->id)
                ->where('is_read', false)
                ->orderBy('id')
                ->pluck('id');
            $unreadCount = $unread->count();
            $firstUnreadId = $unread->first();

            $messages = Message::between(Auth::id(), $user->id)
                ->visibleFor(Auth::id())
                ->with($this->messageWith())
                ->orderBy('id')
                ->paginate(50);

            Message::where('recipient_id', Auth::id())
                ->where('sender_id', $user->id)
                ->where('is_read', false)
                ->update([
                    'is_read' => true,
                    'read_at' => now(),
                ]);
        }

        $recentReels = Video::where('user_id', Auth::id())
            ->where('is_reel', true)
            ->where('is_approved', true)
            ->latest()
            ->limit(12)
            ->get();

        return view('messages.show', [
            'recipient' => $user,
            'messages' => $messages,
            'canMessage' => $canMessage,
            'messagingStatus' => $status,
            'recentReels' => $recentReels,
            'unreadCount' => $unreadCount,
            'firstUnreadId' => $firstUnreadId,
            'theme' => ConversationTheme::forPair(Auth::id(), $user->id),
        ]);
    }

    public function presence(User $user)
    {
        abort_if(Auth::id() === $user->id, 403);

        $online = $user->isOnline();

        return response()->json([
            'online' => $online,
            'label' => $online
                ? 'Online'
                : ($user->last_seen_at ? 'Visto '.$user->last_seen_at->diffForHumans() : 'Offline'),
        ]);
    }

    public function poll(User $user)
    {
        abort_if(Auth::id() === $user->id, 403);

        $viewerId = Auth::id();
        $lastId = max(0, (int) request('last_id', 0));

        Message::where('recipient_id', $viewerId)
            ->where('sender_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        $new = Message::between($viewerId, $user->id)
            ->visibleFor($viewerId)
            ->with($this->messageWith())
            ->where('id', '>', $lastId)
            ->orderBy('id')
            ->get();

        $theme = ConversationTheme::forPair($viewerId, $user->id);
        $html = '';
        $prev = Message::between($viewerId, $user->id)
            ->visibleFor($viewerId)
            ->where('id', '<=', $lastId)
            ->latest('id')
            ->first();

        foreach ($new as $message) {
            $html .= view('messages.partials.message-row', [
                'message' => $message,
                'theme' => $theme,
                'showDateDivider' => $prev === null || $message->created_at->toDateString() !== $prev->created_at->toDateString(),
                'isNewSender' => $prev === null || $prev->sender_id !== $message->sender_id,
            ])->render();
            $prev = $message;
        }

        $mutations = [];
        $sinceRaw = request('since');
        if ($sinceRaw && strtotime((string) $sinceRaw)) {
            $since = Carbon::parse($sinceRaw);
            $changed = Message::between($viewerId, $user->id)
                ->visibleFor($viewerId)
                ->with($this->messageWith())
                ->where('id', '<=', $lastId)
                ->where('updated_at', '>', $since)
                ->orderBy('id')
                ->get();

            foreach ($changed as $message) {
                $mutations[] = [
                    'id' => $message->id,
                    'html' => view('messages.partials.message-row', [
                        'message' => $message,
                        'theme' => $theme,
                        'showDateDivider' => false,
                        'isNewSender' => false,
                    ])->render(),
                ];
            }
        }

        $clearedAt = $theme->cleared_for_everyone_at;
        $clearedEveryoneAt = null;
        if ($clearedAt && (! $sinceRaw || ! strtotime((string) $sinceRaw) || $clearedAt->greaterThan(Carbon::parse($sinceRaw)))) {
            $clearedEveryoneAt = $clearedAt->toIso8601String();
        }

        $readUntil = Message::where('sender_id', $viewerId)
            ->where('recipient_id', $user->id)
            ->where('is_read', true)
            ->max('read_at');

        return response()->json([
            'html' => $html,
            'last_id' => $new->last()?->id ?? $lastId,
            'read_until' => $readUntil ? Carbon::parse($readUntil)->toIso8601String() : null,
            'mutations' => $mutations,
            'cleared_everyone_at' => $clearedEveryoneAt,
            'unread_count' => Message::where('recipient_id', $viewerId)
                ->where('sender_id', $user->id)
                ->where('is_read', false)
                ->count(),
        ]);
    }

    public function updateTheme(User $recipient)
    {
        $validated = request()->validate([
            'background_skin' => ['nullable', 'string', Rule::in(array_keys(ChatSkins::backgrounds()))],
            'message_skin' => ['nullable', 'string', Rule::in(array_keys(ChatSkins::messageSkins()))],
        ]);

        $theme = ConversationTheme::forPair(Auth::id(), $recipient->id);
        $theme->background_skin = $validated['background_skin'] ?? $theme->background_skin;
        $theme->message_skin = $validated['message_skin'] ?? $theme->message_skin;
        $theme->updated_by = Auth::id();
        $theme->save();

        if (request()->wantsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', __('messages.chat_theme_updated'));
    }

    public function store(User $recipient)
    {
        $viewer = Auth::user();
        abort_if($viewer->is($recipient), 422, 'Operazione non valida.');

        [$canMessage, $status] = $this->resolveMessagingStatus($viewer, $recipient);

        if (! $canMessage) {
            if ($status === 'needs_request') {
                $validated = request()->validate(['body' => 'required|string|max:500']);
                MessageRequest::updateOrCreate(
                    ['requester_id' => $viewer->id, 'recipient_id' => $recipient->id],
                    ['status' => 'pending', 'last_message' => $validated['body']]
                );
            }

            if ($status === 'messages_disabled') {
                return redirect()
                    ->route('messages.show', $recipient)
                    ->with('info', __('messages.msg_requests_disabled'));
            }

            return redirect()
                ->route('messages.show', $recipient)
                ->with('success', __('messages.message_request_sent'));
        }

        $type = request('type', 'text');
        $data = [
            'sender_id' => $viewer->id,
            'recipient_id' => $recipient->id,
            'type' => $type,
        ];

        switch ($type) {
            case 'sticker':
                $validated = request()->validate([
                    'sticker' => 'nullable|string|max:255',
                    'sticker_url' => 'nullable|string|max:1000',
                ]);
                $stickerName = trim((string) ($validated['sticker'] ?? 'sticker'));
                $localSticker = match (strtolower($stickerName)) {
                    'love' => '/images/stickers/heart.svg',
                    'fire' => '/images/stickers/fire.svg',
                    'wow' => '/images/stickers/wow.svg',
                    'lol' => '/images/stickers/lol.svg',
                    'star' => '/images/stickers/star.svg',
                    'laugh' => '/images/stickers/laugh.svg',
                    'sad' => '/images/stickers/sad.svg',
                    'kiss' => '/images/stickers/kiss.svg',
                    'party' => '/images/stickers/party.svg',
                    'cool' => '/images/stickers/cool.svg',
                    'clap' => '/images/stickers/clap.svg',
                    'cat' => '/images/stickers/cat.svg',
                    default => null,
                };
                $data['body'] = $stickerName ?: 'sticker';
                // Keep the remote GIPHY URL when one is supplied: GIF/WebP stickers
                // must remain animated instead of being replaced by a local fallback.
                $data['sticker_url'] = $validated['sticker_url'] ?: ($localSticker ?: '/images/stickers/wow.svg');
                break;

            case 'image':
                $validated = request()->validate([
                    'media' => 'required|image|mimes:jpeg,png,gif,webp|max:10240',
                ]);
                $data['media_path'] = $validated['media']->store('messages', 'public');
                $data['body'] = request('body', '');
                break;

            case 'gif':
                $validated = request()->validate([
                    'gif_url' => 'required|url|max:500',
                    'body' => 'nullable|string|max:200',
                ]);
                $data['gif_url'] = $validated['gif_url'];
                $data['body'] = $validated['body'] ?? '';
                break;

            case 'reel':
                $validated = request()->validate([
                    'reel_id' => 'required|exists:videos,id',
                    'body' => 'nullable|string|max:200',
                ]);
                $data['reel_id'] = $validated['reel_id'];
                $data['body'] = $validated['body'] ?? '';
                break;

            default:
                $validated = request()->validate([
                    'body' => 'required|string|max:2000',
                ]);
                $data['body'] = $validated['body'];
                break;
        }

        $data['reply_to_id'] = $this->validReplyToId($viewer->id, $recipient->id);

        $message = Message::create($data);

        ConversationTheme::forPair($viewer->id, $recipient->id)->update(['cleared_for_everyone_at' => null]);

        if ($recipient->wantsNotification('message')) {
            Notification::create([
                'user_id' => $recipient->id,
                'actor_id' => $viewer->id,
                'type' => 'message',
                'notifiable_type' => Message::class,
                'notifiable_id' => $message->id,
                'message' => $type === 'text'
                    ? $validated['body']
                    : 'notifications.msg_'.$type.'|'.json_encode([], JSON_UNESCAPED_UNICODE),
                'is_read' => false,
            ]);
        }

        if (request()->wantsJson()) {
            $message->load($this->messageWith());
            return response()->json([
                'ok' => true,
                'id' => $message->id,
                'html' => $this->renderRow($message, $recipient),
            ]);
        }

        return redirect()->route('messages.show', $recipient);
    }

    public function editMessage(User $recipient)
    {
        abort_if(Auth::id() === $recipient->id, 403);

        $validated = request()->validate([
            'message_id' => 'required|integer|exists:messages,id',
            'body' => 'required|string|max:2000',
        ]);

        $message = Message::findOrFail($validated['message_id']);

        abort_if($message->sender_id !== Auth::id(), 403);
        abort_if($message->isDeletedForEveryone() || $message->isHiddenFor(Auth::id()), 422, __('messages.message_not_editable'));

        $message->update(['body' => $validated['body'], 'edited_at' => now()]);
        $message->load($this->messageWith());

        return response()->json([
            'ok' => true,
            'html' => $this->renderRow($message, $recipient),
        ]);
    }

    public function deleteMessage(User $recipient)
    {
        abort_if(Auth::id() === $recipient->id, 403);

        $validated = request()->validate([
            'message_id' => 'required|integer|exists:messages,id',
            'mode' => ['required', Rule::in(['me', 'everyone'])],
        ]);

        $message = Message::findOrFail($validated['message_id']);

        abort_if($message->sender_id !== Auth::id() && $message->recipient_id !== Auth::id(), 403);

        if ($validated['mode'] === 'everyone') {
            abort_if($message->sender_id !== Auth::id(), 403);
            $message->update(['deleted_for_everyone_at' => now()]);
            $message->load($this->messageWith());

            return response()->json([
                'ok' => true,
                'html' => $this->renderRow($message, $recipient),
            ]);
        }

        $message->hideFor(Auth::id());

        return response()->json([
            'ok' => true,
            'remove' => $message->id,
        ]);
    }

    public function react(User $recipient)
    {
        abort_if(Auth::id() === $recipient->id, 403);

        $validated = request()->validate([
            'message_id' => 'required|integer|exists:messages,id',
            'emoji' => 'required|string|max:24',
        ]);

        $message = Message::findOrFail($validated['message_id']);

        abort_if($message->sender_id !== Auth::id() && $message->recipient_id !== Auth::id(), 403);
        abort_if($message->isDeletedForEveryone() || $message->isHiddenFor(Auth::id()), 422);

        $existing = MessageReaction::query()
            ->where('message_id', $message->id)
            ->where('user_id', Auth::id())
            ->where('emoji', $validated['emoji'])
            ->first();

        if ($existing) {
            $existing->delete();
        } else {
            MessageReaction::query()
                ->where('message_id', $message->id)
                ->where('user_id', Auth::id())
                ->delete();

            MessageReaction::create([
                'message_id' => $message->id,
                'user_id' => Auth::id(),
                'emoji' => $validated['emoji'],
            ]);
        }

        $message->touch();
        $message->load($this->messageWith());

        return response()->json([
            'ok' => true,
            'html' => $this->renderRow($message, $recipient),
        ]);
    }

    public function clearChat(User $recipient)
    {
        abort_if(Auth::id() === $recipient->id, 403);

        $validated = request()->validate([
            'mode' => ['required', Rule::in(['me', 'everyone'])],
        ]);

        $viewerId = Auth::id();

        if ($validated['mode'] === 'everyone') {
            Message::between($viewerId, $recipient->id)->delete();

            ConversationTheme::forPair($viewerId, $recipient->id)->update(['cleared_for_everyone_at' => now()]);

            return response()->json(['ok' => true, 'cleared_everyone_at' => now()->toIso8601String()]);
        }

        Message::between($viewerId, $recipient->id)
            ->visibleFor($viewerId)
            ->get()
            ->each->hideFor($viewerId);

        return response()->json(['ok' => true]);
    }

    private function validReplyToId(int $viewerId, int $recipientId): ?int
    {
        $id = (int) request('reply_to_id', 0);
        if ($id <= 0) {
            return null;
        }

        return Message::between($viewerId, $recipientId)->whereKey($id)->exists() ? $id : null;
    }

    private function renderRow(Message $message, User $recipient): string
    {
        $theme = ConversationTheme::forPair(Auth::id(), $recipient->id);

        return view('messages.partials.message-row', [
            'message' => $message,
            'theme' => $theme,
            'showDateDivider' => false,
            'isNewSender' => false,
        ])->render();
    }

    public function acceptRequest(User $user)
    {
        MessageRequest::query()
            ->where('requester_id', $user->id)
            ->where('recipient_id', Auth::id())
            ->where('status', 'pending')
            ->update(['status' => 'accepted']);

        return redirect()->route('messages.show', $user)->with('success', __('messages.message_request_accepted'));
    }

    private function resolveMessagingStatus(User $viewer, User $recipient): array
    {
        $isFollower = $recipient->followers()->where('follower_id', $viewer->id)->exists();
        $isFollowingRecipient = $viewer->following()->where('followed_id', $recipient->id)->exists();

        if ($isFollower || $isFollowingRecipient) {
            return [true, 'followers_allowed'];
        }

        if (($recipient->preferences['content']['allow_messages'] ?? true) === false) {
            return [false, 'messages_disabled'];
        }

        $outgoingRequest = MessageRequest::query()
            ->where('requester_id', $viewer->id)
            ->where('recipient_id', $recipient->id)
            ->first();

        if ($outgoingRequest?->status === 'accepted') {
            return [true, 'request_accepted'];
        }

        if ($outgoingRequest?->status === 'pending') {
            return [false, 'awaiting_acceptance'];
        }

        $incomingAccepted = MessageRequest::query()
            ->where('requester_id', $recipient->id)
            ->where('recipient_id', $viewer->id)
            ->where('status', 'accepted')
            ->exists();

        if ($incomingAccepted) {
            return [true, 'request_accepted'];
        }

        $incomingPending = MessageRequest::query()
            ->where('requester_id', $recipient->id)
            ->where('recipient_id', $viewer->id)
            ->where('status', 'pending')
            ->exists();

        if ($incomingPending) {
            return [false, 'pending_request'];
        }

        return [false, 'needs_request'];
    }
}
