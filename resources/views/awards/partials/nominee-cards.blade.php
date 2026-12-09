{{--
    Nominee poster cards: ranking badge, share, photo, name, vote button.
    Used by the event awards page and the category ballot.

    Expects: $nominees, $event, $category, $votingOpen
    Optional: $limit (int), $showRank (bool, default true)
--}}
@php
    $limit     = $limit ?? null;
    $showRank  = $showRank ?? true;
    $shown     = $limit ? $nominees->take($limit) : $nominees;
    $catUrl    = route('awards.category', ['event' => $event->slug, 'category' => $category->slug]);
    $ordinal   = function (int $n): string {
        $suffixes = [1 => 'st', 2 => 'nd', 3 => 'rd'];
        $tail     = $n % 100;

        if ($tail >= 11 && $tail <= 13) {
            return $n . 'th';
        }

        return $n . ($suffixes[$n % 10] ?? 'th');
    };
@endphp

@once
<style>
.nm-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(146px, 1fr));
    gap: 12px;
}
.nm-card {
    position: relative;
    background: #171a21;
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 16px;
    padding: 7px;
    display: flex;
    flex-direction: column;
    transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
}
.nm-card:hover {
    transform: translateY(-3px);
    border-color: rgba(255,255,255,.16);
    box-shadow: 0 16px 34px rgba(6,8,12,.35);
}
.nm-media {
    position: relative;
    aspect-ratio: 3 / 4;
    border-radius: 11px;
    overflow: hidden;
    background: #0e1016;
    isolation: isolate;
}
.nm-media img {
    width: 100%; height: 100%;
    object-fit: cover;
    object-position: center top;
    display: block;
    transition: transform .45s ease;
}
.nm-card:hover .nm-media img { transform: scale(1.045); }
.nm-ph {
    position: relative;
    width: 100%; height: 100%;
    display: grid; place-items: center;
    background:
        radial-gradient(120% 90% at 50% 0%, rgba(252,76,0,.18) 0%, rgba(252,76,0,0) 62%),
        linear-gradient(165deg, #262c38 0%, #171b23 55%, #0d1015 100%);
    color: rgba(255,255,255,.82);
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: 1.55rem;
    letter-spacing: 1.5px;
    text-shadow: 0 2px 12px rgba(0,0,0,.35);
}
.nm-ph::before {
    content: '';
    position: absolute; inset: 10% 16%;
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 50%;
}
.nm-ph span { position: relative; z-index: 1; }
.nm-scrim {
    position: absolute; inset: 0;
    background: linear-gradient(180deg, rgba(9,11,15,.34) 0%, rgba(9,11,15,0) 34%, rgba(9,11,15,.62) 70%, rgba(9,11,15,.95) 100%);
    pointer-events: none;
}
.nm-rank {
    position: absolute; top: 8px; left: 8px;
    z-index: 3;
    padding: 3px 7px;
    border-radius: 7px;
    font-size: .68rem;
    font-weight: 800;
    letter-spacing: .2px;
    line-height: 1.35;
    background: rgba(12,14,19,.55);
    color: #fff;
    border: 1px solid rgba(255,255,255,.16);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
}
.nm-rank-1 { background: linear-gradient(135deg, #ffd66b 0%, #e6a91c 100%); color: #241802; border-color: rgba(255,255,255,.35); }
.nm-rank-2 { background: linear-gradient(135deg, #eef2f7 0%, #b7c0cc 100%); color: #1b1f26; border-color: rgba(255,255,255,.35); }
.nm-rank-3 { background: linear-gradient(135deg, #efb68c 0%, #c07b47 100%); color: #2a1608; border-color: rgba(255,255,255,.3); }
.nm-share {
    position: absolute; top: 7px; right: 7px;
    z-index: 4;
    width: 26px; height: 26px;
    display: grid; place-items: center;
    padding: 0;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.18);
    background: rgba(12,14,19,.5);
    color: #fff;
    cursor: pointer;
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    transition: background .18s ease, transform .18s ease;
}
.nm-share:hover { background: rgba(252,76,0,.92); border-color: rgba(252,76,0,.92); transform: scale(1.06); }
.nm-share svg { width: 13px; height: 13px; display: block; }
.nm-share::after { content: ''; position: absolute; inset: -7px; }
.nm-info {
    position: absolute;
    left: 8px; right: 8px; bottom: 9px;
    z-index: 3;
    text-align: center;
    pointer-events: none;
}
.nm-name {
    margin: 0;
    color: #fff;
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    font-size: .86rem;
    line-height: 1.22;
    text-shadow: 0 1px 10px rgba(0,0,0,.55);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.nm-votes {
    display: block;
    margin-top: 2px;
    font-size: .68rem;
    font-weight: 600;
    color: rgba(255,255,255,.66);
    letter-spacing: .2px;
}
.nm-hit {
    position: absolute; inset: 0;
    z-index: 2;
    border-radius: inherit;
}
.nm-vote {
    margin-top: 7px;
    display: flex; align-items: center; justify-content: center; gap: 6px;
    width: 100%;
    min-height: 34px;
    padding: 6px 10px;
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,.16);
    background: rgba(255,255,255,.07);
    color: #fff;
    font-size: .82rem;
    font-weight: 600;
    text-decoration: none;
    position: relative;
    z-index: 3;
    transition: background .18s ease, border-color .18s ease, color .18s ease;
}
.nm-vote:hover { background: #fc4c00; border-color: #fc4c00; color: #fff; }
.nm-vote.is-closed {
    background: rgba(255,255,255,.04);
    color: rgba(255,255,255,.45);
    border-color: rgba(255,255,255,.08);
    cursor: not-allowed;
}
.nm-vote.is-closed:hover { background: rgba(255,255,255,.04); border-color: rgba(255,255,255,.08); color: rgba(255,255,255,.45); }

.nm-toast {
    position: fixed;
    left: 50%; bottom: 28px;
    transform: translate(-50%, 14px);
    z-index: 9999;
    background: #10131a;
    color: #fff;
    border: 1px solid rgba(255,255,255,.14);
    border-radius: 50px;
    padding: 10px 20px;
    font-size: .85rem;
    font-weight: 600;
    opacity: 0;
    pointer-events: none;
    transition: opacity .22s ease, transform .22s ease;
    box-shadow: 0 18px 40px rgba(6,8,12,.4);
}
.nm-toast.is-on { opacity: 1; transform: translate(-50%, 0); }

@media (max-width: 991.98px) {
    .nm-grid { grid-template-columns: repeat(auto-fill, minmax(132px, 1fr)); gap: 10px; }
}
@media (max-width: 767.98px) {
    .nm-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; }
    .nm-card { border-radius: 13px; padding: 5px; }
    .nm-media { border-radius: 9px; }
    .nm-rank { top: 6px; left: 6px; padding: 2px 5px; font-size: .6rem; border-radius: 6px; }
    .nm-share { top: 5px; right: 5px; width: 22px; height: 22px; }
    .nm-share::after { inset: -8px; }
    .nm-share svg { width: 11px; height: 11px; }
    .nm-info { left: 5px; right: 5px; bottom: 6px; }
    .nm-name { font-size: .72rem; -webkit-line-clamp: 2; }
    .nm-votes { font-size: .6rem; margin-top: 1px; }
    .nm-vote { min-height: 28px; font-size: .72rem; border-radius: 8px; margin-top: 5px; padding: 4px 6px; }
}
@media (max-width: 359.98px) {
    .nm-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
</style>
@endonce

<div class="nm-grid">
    @foreach($shown as $nominee)
        @php
            $rank     = $loop->iteration;
            $image    = $nominee->image_url;
            $voteUrl  = route('awards.vote.create', [
                'event'    => $event->slug,
                'category' => $category->slug,
                'nominee'  => $nominee->id,
            ]);
            $shareUrl = $catUrl . '#nominee-' . $nominee->id;
        @endphp
        <article class="nm-card" id="nominee-{{ $nominee->id }}">
            <div class="nm-media">
                @if($image)
                    <img src="{{ $image }}" alt="{{ $nominee->name }}" loading="lazy" decoding="async">
                @else
                    <div class="nm-ph"><span>{{ $nominee->initials }}</span></div>
                @endif

                <span class="nm-scrim" aria-hidden="true"></span>

                @if($showRank)
                    <span class="nm-rank nm-rank-{{ $rank <= 3 ? $rank : 'x' }}">{{ $ordinal($rank) }}</span>
                @endif

                <button type="button" class="nm-share"
                        data-share-url="{{ $shareUrl }}"
                        data-share-title="Vote for {{ $nominee->name }}"
                        aria-label="Share {{ $nominee->name }}">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/>
                        <path d="M8.6 10.7 15.4 6.9l1 1.7-6.8 3.8zm0 2.6 6.8 3.8-1 1.7-6.8-3.8z"/>
                    </svg>
                </button>

                <div class="nm-info">
                    <h3 class="nm-name">{{ $nominee->name }}</h3>
                    <span class="nm-votes">{{ number_format($nominee->votes_count) }} {{ \Illuminate\Support\Str::plural('vote', (int) $nominee->votes_count) }}</span>
                </div>

                @if($votingOpen)
                    <a class="nm-hit" href="{{ $voteUrl }}" aria-label="Vote for {{ $nominee->name }}"></a>
                @endif
            </div>

            @if($votingOpen)
                <a class="nm-vote" href="{{ $voteUrl }}">Vote</a>
            @else
                <span class="nm-vote is-closed" title="{{ $category->votingWindow()['label'] }}">Voting closed</span>
            @endif
        </article>
    @endforeach
</div>

@once
<script>
(function () {
    var toast = null;
    var toastTimer = null;

    function showToast(text) {
        if (!toast) {
            toast = document.createElement('div');
            toast.className = 'nm-toast';
            toast.setAttribute('role', 'status');
            document.body.appendChild(toast);
        }

        toast.textContent = text;
        // restart the transition even when tapped twice
        void toast.offsetWidth;
        toast.classList.add('is-on');

        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { toast.classList.remove('is-on'); }, 1900);
    }

    document.addEventListener('click', function (e) {
        var btn = e.target.closest ? e.target.closest('.nm-share') : null;
        if (!btn) return;

        e.preventDefault();
        e.stopPropagation();

        var url = btn.getAttribute('data-share-url');
        var title = btn.getAttribute('data-share-title') || document.title;

        if (navigator.share) {
            navigator.share({ title: title, url: url }).catch(function () {});
            return;
        }

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url).then(function () {
                showToast('Link copied. Share it so they can vote.');
            }).catch(function () {
                showToast('Could not copy the link.');
            });
            return;
        }

        showToast('Open ' + url + ' to share.');
    });
})();
</script>
@endonce
