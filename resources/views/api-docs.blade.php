<x-layout :title="'API Documentation · ' . \App\Models\AppSetting::get('site_name')">

    <div class="max-w-4xl mx-auto space-y-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-zinc-900 dark:text-white mb-2">Clipzy API Documentation</h1>
            <p class="text-zinc-400">Complete API reference for Flutter mobile app integration</p>
        </div>

        <!-- Public APIs -->
        <div class="rounded-[24px] border border-emerald-400/20 dark:border-emerald-400/20 bg-emerald-500/5 dark:bg-emerald-500/5 backdrop-blur-xl p-6">
            <h2 class="text-xl font-semibold text-zinc-900 dark:text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                Public APIs (No Auth)
            </h2>
            <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-4">These endpoints are publicly accessible and do not require a bearer token.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-3"><code class="text-zinc-800 dark:text-white font-mono">POST /api/v1/auth/register</code></div>
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-3"><code class="text-zinc-800 dark:text-white font-mono">POST /api/v1/auth/login</code></div>
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-3"><code class="text-zinc-800 dark:text-white font-mono">GET /api/v1/home</code></div>
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-3"><code class="text-zinc-800 dark:text-white font-mono">GET /api/v1/feed</code></div>
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-3"><code class="text-zinc-800 dark:text-white font-mono">GET /api/v1/videos/{slug}</code></div>
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-3"><code class="text-zinc-800 dark:text-white font-mono">GET /api/v1/videos/{slug}/comments</code></div>
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-3"><code class="text-zinc-800 dark:text-white font-mono">GET /api/v1/explore</code></div>
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-3"><code class="text-zinc-800 dark:text-white font-mono">GET /api/v1/creators</code></div>
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-3"><code class="text-zinc-800 dark:text-white font-mono">GET /api/v1/creators/{username}</code></div>
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-3"><code class="text-zinc-800 dark:text-white font-mono">GET /api/v1/sounds</code></div>
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-3"><code class="text-zinc-800 dark:text-white font-mono">GET /api/v1/sounds/{slug}</code></div>
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-3"><code class="text-zinc-800 dark:text-white font-mono">GET /api/v1/settings</code></div>
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-3"><code class="text-zinc-800 dark:text-white font-mono">POST /api/v1/videos/{video}/share</code></div>
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-3"><code class="text-zinc-800 dark:text-white font-mono">POST /api/v1/videos/{video}/view</code></div>
            </div>
        </div>

        <!-- Authentication APIs -->
        <div class="rounded-[24px] border border-zinc-200/60 dark:border-white/10 bg-white/90 dark:bg-[#171717]/90 backdrop-blur-xl p-6">
            <h2 class="text-xl font-semibold text-zinc-900 dark:text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                </svg>
                Authentication APIs
            </h2>

            <div class="space-y-4">
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs font-mono rounded">POST</span>
                        <code class="text-white font-mono">/api/v1/auth/register</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Register a new user account</p>
                    <div class="text-xs text-zinc-500 dark:text-zinc-500">
                        <strong>Body:</strong> name, email, password, password_confirmation
                    </div>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs font-mono rounded">POST</span>
                        <code class="text-white font-mono">/api/v1/auth/login</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Authenticate user and get access token</p>
                    <div class="text-xs text-zinc-500 dark:text-zinc-500">
                        <strong>Body:</strong> email, password, remember (optional)
                    </div>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-red-500/20 text-red-400 text-xs font-mono rounded">POST</span>
                        <code class="text-white font-mono">/api/v1/auth/logout</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Logout user (requires authentication)</p>
                    <div class="text-xs text-zinc-500 dark:text-zinc-500">
                        <strong>Headers:</strong> Authorization: Bearer {token}
                    </div>
                </div>
            </div>
        </div>

        <!-- Feed & Videos APIs -->
        <div class="rounded-[24px] border border-zinc-200/60 dark:border-white/10 bg-white/90 dark:bg-[#171717]/90 backdrop-blur-xl p-6">
            <h2 class="text-xl font-semibold text-zinc-900 dark:text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"/>
                </svg>
                Feed & Videos APIs
            </h2>

            <div class="space-y-4">
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-mono rounded">GET</span>
                        <code class="text-white font-mono">/api/v1/home</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Get homepage content</p>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-mono rounded">GET</span>
                        <code class="text-white font-mono">/api/v1/feed</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Get personalized video feed</p>
                    <div class="text-xs text-zinc-500 dark:text-zinc-500">
                        <strong>Query:</strong> page, limit
                    </div>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-mono rounded">GET</span>
                        <code class="text-white font-mono">/api/v1/videos/{slug}</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Get detailed video information</p>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-mono rounded">GET</span>
                        <code class="text-white font-mono">/api/v1/videos/{slug}/comments</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Get video comments</p>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs font-mono rounded">POST</span>
                        <code class="text-white font-mono">/api/v1/videos/upload</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Upload a new video (requires auth)</p>
                    <div class="text-xs text-zinc-500 dark:text-zinc-500">
                        <strong>Body:</strong> Multipart form data - video file, title, description, etc.
                    </div>
                </div>
            </div>
        </div>

        <!-- User Actions APIs -->
        <div class="rounded-[24px] border border-zinc-200/60 dark:border-white/10 bg-white/90 dark:bg-[#171717]/90 backdrop-blur-xl p-6">
            <h2 class="text-xl font-semibold text-zinc-900 dark:text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-pink-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
                </svg>
                User Actions APIs
            </h2>

            <div class="space-y-4">
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-mono rounded">GET</span>
                        <code class="text-white font-mono">/api/v1/me</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Get current user profile (requires auth)</p>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-orange-500/20 text-orange-400 text-xs font-mono rounded">PUT</span>
                        <code class="text-white font-mono">/api/v1/me/profile</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Update user profile (requires auth)</p>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs font-mono rounded">POST</span>
                        <code class="text-white font-mono">/api/v1/creators/{user}/follow</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Follow/unfollow a creator (requires auth)</p>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs font-mono rounded">POST</span>
                        <code class="text-white font-mono">/api/v1/videos/{video}/like</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Like/unlike a video (requires auth)</p>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs font-mono rounded">POST</span>
                        <code class="text-white font-mono">/api/v1/videos/{video}/save</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Save/unsave a video (requires auth)</p>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs font-mono rounded">POST</span>
                        <code class="text-white font-mono">/api/v1/videos/{video}/share</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Share a video</p>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs font-mono rounded">POST</span>
                        <code class="text-white font-mono">/api/v1/videos/{video}/view</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Record a video view</p>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs font-mono rounded">POST</span>
                        <code class="text-white font-mono">/api/v1/videos/{video}/comments</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Add comment to video (requires auth)</p>
                    <div class="text-xs text-zinc-500 dark:text-zinc-500">
                        <strong>Body:</strong> body (comment text), parent_id (optional for replies)
                    </div>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs font-mono rounded">POST</span>
                        <code class="text-white font-mono">/api/v1/comments/{comment}/like</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Like/unlike a comment (requires auth)</p>
                </div>
            </div>
        </div>

        <!-- Discovery APIs -->
        <div class="rounded-[24px] border border-zinc-200/60 dark:border-white/10 bg-white/90 dark:bg-[#171717]/90 backdrop-blur-xl p-6">
            <h2 class="text-xl font-semibold text-zinc-900 dark:text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-cyan-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                </svg>
                Discovery & Browse APIs
            </h2>

            <div class="space-y-4">
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-mono rounded">GET</span>
                        <code class="text-white font-mono">/api/v1/explore</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Get explore/trending content</p>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-mono rounded">GET</span>
                        <code class="text-white font-mono">/api/v1/creators</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Browse all creators</p>
                    <div class="text-xs text-zinc-500 dark:text-zinc-500">
                        <strong>Query:</strong> page, limit, search
                    </div>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-mono rounded">GET</span>
                        <code class="text-white font-mono">/api/v1/creators/{username}</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Get creator profile and videos</p>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-mono rounded">GET</span>
                        <code class="text-white font-mono">/api/v1/sounds</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Browse audio tracks</p>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-mono rounded">GET</span>
                        <code class="text-white font-mono">/api/v1/sounds/{slug}</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Get sound details and related videos</p>
                </div>
            </div>
        </div>

        <!-- Monetization APIs -->
        <div class="rounded-[24px] border border-zinc-200/60 dark:border-white/10 bg-white/90 dark:bg-[#171717]/90 backdrop-blur-xl p-6">
            <h2 class="text-xl font-semibold text-zinc-900 dark:text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                </svg>
                Monetization APIs (Creator Only)
            </h2>

            <div class="space-y-4">
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-mono rounded">GET</span>
                        <code class="text-white font-mono">/api/v1/monetization/dashboard</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Get monetization dashboard with earnings overview (requires auth)</p>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-mono rounded">GET</span>
                        <code class="text-white font-mono">/api/v1/monetization/earnings</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Get earnings history (requires auth)</p>
                    <div class="text-xs text-zinc-500 dark:text-zinc-500">
                        <strong>Query:</strong> page, limit
                    </div>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-mono rounded">GET</span>
                        <code class="text-white font-mono">/api/v1/monetization/payouts</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Get payout history (requires auth)</p>
                    <div class="text-xs text-zinc-500 dark:text-zinc-500">
                        <strong>Query:</strong> page, limit
                    </div>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs font-mono rounded">POST</span>
                        <code class="text-white font-mono">/api/v1/monetization/payouts/request</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Request payout (requires auth)</p>
                    <div class="text-xs text-zinc-500 dark:text-zinc-500">
                        <strong>Body:</strong> amount (minimum payout amount required)
                    </div>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-mono rounded">GET</span>
                        <code class="text-white font-mono">/api/v1/monetization/settings</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Get monetization settings (requires auth)</p>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-orange-500/20 text-orange-400 text-xs font-mono rounded">PUT</span>
                        <code class="text-white font-mono">/api/v1/monetization/settings</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Update monetization settings (requires auth)</p>
                    <div class="text-xs text-zinc-500 dark:text-zinc-500">
                        <strong>Body:</strong> monetization_requested (boolean)
                    </div>
                </div>
            </div>
        </div>

        <!-- AI Assistant APIs -->
        <div class="rounded-[24px] border border-zinc-200/60 dark:border-white/10 bg-white/90 dark:bg-[#171717]/90 backdrop-blur-xl p-6">
            <h2 class="text-xl font-semibold text-zinc-900 dark:text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                </svg>
                AI Assistant APIs
            </h2>

            <div class="space-y-4">
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-mono rounded">GET</span>
                        <code class="text-white font-mono">/api/v1/ai/generations</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Get AI generation history (requires auth)</p>
                    <div class="text-xs text-zinc-500 dark:text-zinc-500">
                        <strong>Query:</strong> page, limit
                    </div>
                </div>

                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs font-mono rounded">POST</span>
                        <code class="text-white font-mono">/api/v1/ai/generate</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Generate video metadata using AI (requires auth)</p>
                    <div class="text-xs text-zinc-500 dark:text-zinc-500">
                        <strong>Body:</strong> prompt (description of video content)
                    </div>
                </div>
            </div>
        </div>

        <!-- Settings APIs -->
        <div class="rounded-[24px] border border-zinc-200/60 dark:border-white/10 bg-white/90 dark:bg-[#171717]/90 backdrop-blur-xl p-6">
            <h2 class="text-xl font-semibold text-zinc-900 dark:text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.947c-1.136-.653-2.46.312-2.46 1.64v.071c0 .57.445 1.043 1.002 1.086a1.532 1.532 0 011.195 1.195c.042.557.516 1.002 1.086 1.002h.071c1.327 0 2.293 1.324 1.64 2.46a1.532 1.532 0 01-.947 2.286c-1.56.38-1.56 2.6 0 2.98a1.532 1.532 0 01.947 2.286c.653 1.136-.312 2.46-1.64 2.46h-.071c-.57 0-1.043-.445-1.086-1.002a1.532 1.532 0 01-1.195-1.195c-.042-.557-.516-1.002-1.002-1.002h-.071c-1.327 0-2.293-1.324-2.46-2.46a1.532 1.532 0 01-2.286-.947c-1.56-.38-1.56-2.6 0-2.98a1.532 1.532 0 01.947-2.286c1.136.653 2.46-.312 2.46-1.64v-.071c0-.57-.445-1.043-1.002-1.086a1.532 1.532 0 01-1.195-1.195c-.042-.557-.516-1.002-1.086-1.002h-.071c-1.327 0-2.293-1.324-2.46-2.46zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
                </svg>
                Settings APIs
            </h2>

            <div class="space-y-4">
                <div class="bg-zinc-100/80 dark:bg-black/20 rounded-lg p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-mono rounded">GET</span>
                        <code class="text-white font-mono">/api/v1/settings</code>
                    </div>
                    <p class="text-zinc-700 dark:text-zinc-300 text-sm mb-2">Get app settings and configuration</p>
                    <div class="text-xs text-zinc-500 dark:text-zinc-500">
                        <strong>Returns:</strong> rpm, payout_minimum, max_upload_size, app_name, app_version
                    </div>
                </div>
            </div>
        </div>

        <!-- API Usage Notes -->
        <div class="rounded-[24px] border border-zinc-200/60 dark:border-white/10 bg-white/90 dark:bg-[#171717]/90 backdrop-blur-xl p-6">
            <h2 class="text-xl font-semibold text-zinc-900 dark:text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                API Usage Notes
            </h2>

            <div class="space-y-4 text-sm text-zinc-300">
                <div class="bg-blue-500/10 border border-blue-500/20 rounded-lg p-4">
                    <h3 class="font-semibold text-blue-400 mb-2">Authentication</h3>
                    <p>Use <code class="bg-zinc-200/80 dark:bg-black/40 px-2 py-1 rounded text-xs">Authorization: Bearer {token}</code> header for authenticated endpoints.</p>
                    <p class="mt-1">Get token from <code class="bg-zinc-200/80 dark:bg-black/40 px-2 py-1 rounded text-xs">POST /api/v1/auth/login</code></p>
                </div>

                <div class="bg-yellow-500/10 border border-yellow-500/20 rounded-lg p-4">
                    <h3 class="font-semibold text-yellow-400 mb-2">Rate Limiting</h3>
                    <p>API requests are rate limited. Check response headers for limit information.</p>
                </div>

                <div class="bg-purple-500/10 border border-purple-500/20 rounded-lg p-4">
                    <h3 class="font-semibold text-purple-400 mb-2">File Uploads</h3>
                    <p>For video uploads, use multipart/form-data. Check <code>/api/v1/settings</code> for maximum file size limit.</p>
                    <p>Supported formats: MP4, MOV, AVI</p>
                </div>

                <div class="bg-green-500/10 border border-green-500/20 rounded-lg p-4">
                    <h3 class="font-semibold text-green-400 mb-2">Response Format</h3>
                    <p>All responses are in JSON format. Paginated responses include meta information:</p>
                    <pre class="bg-zinc-200/80 dark:bg-black/40 p-2 rounded text-xs mt-2"><code class="text-zinc-800 dark:text-zinc-200">// Regular response
{
  "data": {...}
}

// Paginated response
{
  "data": [...],
  "meta": {
    "current_page": 1,
    "last_page": 5,
    "per_page": 20,
    "total": 100,
    "has_more_pages": true
  }
}</code></pre>
                </div>

                <div class="bg-cyan-500/10 border border-cyan-500/20 rounded-lg p-4">
                    <h3 class="font-semibold text-cyan-400 mb-2">Pagination</h3>
                    <p>APIs that return lists support pagination with <code>page</code> and <code>limit</code> query parameters.</p>
                    <p>Default limit is usually 20 items per page.</p>
                </div>
            </div>
        </div>
    </div>

</x-layout>
