<x-app-layout>
<div class="bg-gray-100 min-h-screen p-6">
    <div class="max-w-6xl mx-auto mb-6">
        <a href="{{ redirect()->back() }}" class="text-sm font-semibold text-red-600 hover:text-red-800 transition-colors">&larr; Back to Annoucement Postings</a>
        <h1 class="text-3xl font-bold text-gray-900 mt-2">{{ $announcement->title }}</h1>
        <p class="text-sm text-gray-500 font-mono mt-1">Internal Announcement ID: {{ $announcement->id }}</p>
    </div>

    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 bg-white p-8 rounded-xl shadow-sm border border-gray-100 space-y-6">

            <div>
                <h3 class="text-lg font-bold text-gray-900 mb-3 border-b pb-1">Announcement Details</h3>
                <div class="prose max-w-none text-gray-700 leading-relaxed text-sm">
                    {!! $announcement->details !!}
                </div>
            </div>


        </div>
    </div>
    <script>
    function shareJobLink(url, title, btnElement) {
        const textLabel = btnElement.querySelector('.btn-text');

        // Web Share API support (Mobile / Modern Browsers)
        if (navigator.share) {
            navigator.share({
                title: title,
                text: 'Check out this job posting: ' + title,
                url: url
            }).catch(err => console.log('Share canceled or failed:', err));
        } else {
            // Fallback: Copy link directly to Clipboard
            navigator.clipboard.writeText(url).then(() => {
                if (textLabel) {
                    const originalText = textLabel.textContent;
                    textLabel.textContent = 'Link Copied!';
                    btnElement.classList.add('bg-green-100', 'text-green-800');

                    setTimeout(() => {
                        textLabel.textContent = originalText;
                        btnElement.classList.remove('bg-green-100', 'text-green-800');
                    }, 2000);
                }
            }).catch(err => {
                alert('Could not copy link: ' + url);
            });
        }
    }
    </script>
</div>
</x-app-layout>

