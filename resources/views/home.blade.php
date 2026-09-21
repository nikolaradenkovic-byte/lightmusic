<x-layout title="Home">
    @can('edit', $post)
        <a href="/posts/1/edit">Edit</a>
    @endcan
</x-layout>
