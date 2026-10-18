<x-layout title="Home">
    <form method="POST" enctype="multipart/form-data" action="/songs" class="space-y-4">
        @csrf
        <div class="col-span-full">
            <label for="title" class="block text-sm/6 font-medium">Create New Song</label>
            <div class="mt-2">
                <input type="text" id="title" name="title" class="input w-full @error('title') input-error @enderror" placeholder="Title" />
                <x-forms.error name="title" />
            </div>
        </div>

        <label for="audio" class="block text-xs font-medium mb-1">Upload Song</label>
        <input type="file" name="audio" id="audio" accept="audio/mpeg" class="file-input @error('audio') file-input-error @enderror">
        <x-forms.error name="audio" />

        <label for="icon" class="block text-xs font-medium mb-1">Upload Icon</label>
        <input type="file" name="icon" id="icon" accept="image/webp" class="file-input @error('icon') file-input-error @enderror">
        <x-forms.error name="icon" />

        <input type="number" name="duration" id="duration" value=0 hidden>
        <x-forms.error name="duration" />

        <p>Have a song that you want to save?</p>

        <div class="mt-6 flex items-center gap-x-6">
            <button type="submit" class="btn btn-soft button-success">Save</button>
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
