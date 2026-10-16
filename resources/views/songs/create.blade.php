<x-layout title="Home">
    <form method="POST" enctype="multipart/form-data" action="/songs" class="space-y-4">
        @csrf
        <div class="col-span-full">
            <label for="title" class="block text-sm/6 font-medium text-white">Create New Song</label>
            <div class="mt-2">
                <input type="text" id="title" name="title" class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" placeholder="Title" required />
                <x-forms.error name="title" />
            </div>
        </div>

        <label for="audio" class="block text-xs font-medium text-gray-300 mb-1">Upload Song</label>
        <input type="file" name="audio" id="audio" accept="audio/mpeg" class="mt-2 block text-sm text-gray-400 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-950 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-indigo-900">
        <x-forms.error name="audio" />

        <label for="icon" class="block text-xs font-medium text-gray-300 mb-1">Upload Icon</label>
        <input type="file" name="icon" id="icon" accept="image/webp" class="mt-2 block text-sm text-gray-400 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-950 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-indigo-900">
        <x-forms.error name="icon" />

        <input type="number" name="duration" id="duration" value=0 hidden>
        <x-forms.error name="duration" />

        <div class="mt-6 flex items-center gap-x-6">
            <button type="submit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Save</button>
        </div>
    </form>
    <script>
        document.getElementById("audio").addEventListener("change", function(e) {
            const file = e.target.files[0];
            if (!file) return;
            const audio = new Audio(URL.createObjectURL(file));
            audio.onloadedmetadata = () => {
                document.getElementById("duration").value = Math.round(audio.duration);
                URL.revokeObjectURL(audio.src);
            };
        });
    </script>
</x-layout>
