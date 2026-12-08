{{-- Injected client-side translations --}}
<script>
    window.i18n = {!! json_encode([
        'no_results' => __('common.no_results_for'),
        'no_friends' => __('common.no_friends_available'),
        'recipients_error' => __('common.recipients_error'),
        'remove' => __('common.remove'),
        'save' => __('common.save'),
        'unsave_label' => __('feed.unsave_label'),
        'save_label' => __('feed.save_label'),
        'none_gif' => __('sounds.none_gif'),
        'none_sticker' => __('sounds.none_sticker'),
        'giphy_missing' => __('sounds.giphy_missing'),
        'giphy_invalid' => __('sounds.giphy_invalid'),
        'load_err_gif' => __('sounds.load_err_gif'),
        'load_err_sticker' => __('sounds.load_err_sticker'),
    ], JSON_UNESCAPED_UNICODE) !!};
</script>
