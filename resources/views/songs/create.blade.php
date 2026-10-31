<x-layout.layout title="Home">
    <form method="POST" enctype="multipart/form-data" action="/songs">
        @csrf
        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4 mx-auto">
            <legend class="fieldset-legend">New Song</legend>

            <label class="label" for="title">Title</label>
            <input class="input" name="title" placeholder="Title" id="title" @error('title') file-input-error @enderror required />
            <x-forms.error name="title" />

            <label class="label" for="audio">Upload Song</label>
            <input type="file" name="audio" id="audio" accept="audio/mpeg" class="file-input @error('audio') file-input-error @enderror">
            <x-forms.error name="audio" />

            <label for="icon" class="label">Upload Icon</label>
            <input type="file" name="icon" id="icon" accept="image/webp" class="file-input @error('icon') file-input-error @enderror">
            <x-forms.error name="icon" />

            <input type="number" name="duration" id="duration" value=0 hidden>
            <x-forms.error name="duration" />
            <x-forms.error name="files" />

            <button class="btn btn-neutral mt-4">Create</button>
        </fieldset>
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
</x-layout.layout>
