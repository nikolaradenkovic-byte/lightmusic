<x-modal name="create-genre" title="Create genre">
            <form method="POST" action="{{ route('genre.store')}}">
                @csrf
                <div class="space-y-6">
                    <x-form.field
                    label="Name"
                    name="name"
                    placeholder="Enter a title for your genre"
                    autofocus
                    required
                    />

                    <x-form.field type="textarea" name="description" label="Description" placeholder="Enter genre description" />

                    <div class="flex justify-end gap-x-5">
                        <button type="button" @click="$dispatch('close-modal')">Cancel</button>
                        <button type="submit" class="btn">Create</button>
                    </div>
                </div>
            </form>
        </x-modal>
