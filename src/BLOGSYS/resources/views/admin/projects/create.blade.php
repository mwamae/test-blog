<x-app-layout>
    <x-slot name="additional">
        <style></style>
        <script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
    </x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Create Project') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('error'))
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 5000)"
                    class=" bg-red-400 text-white py-4 px-8 block shadow rounded-lg"
                >{{ session('error') }}</p>
            @endif
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 px-8 text-gray-900">
                    <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="user_id" value="{{ Auth::user()->id}}">
                        <div class="w-full h-[400px]">
                            <img id="preview" alt="Preview Image" class="mx-auto w-auto h-[400px]" style="display:hidden">
                        </div>
                        <div class="py-2">
                            <x-input-label for="thumbnail" value="{{ __('Thumbnail') }}" />
                            <x-text-input name="thumbnail" class="mt-1 w-full" id="thumnail" type="file" autocomplete="thumbnail" accept="image/*" onchange="showPreview(event);" />
                            <p class="text-gray-600 text-xs italic">Recommended size 600 x 400 px</p>
                            <x-input-error :messages="$errors->ProjectStoreRequest->get('thumbnail')" class="mt-2" />

                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="py-2">
                                <x-input-label for="title" value="{{ __('Title') }}" />
                                <x-text-input name="title" class="mt-1 w-full" id="title" type="text" autocomplete="title" />
                                <x-input-error :messages="$errors->ProjectStoreRequest->get('title')" class="mt-2" />
                            </div>
                            <div class="py-2">
                                <x-input-label for="uniq" value="{{ __('Uniq') }}" />
                                <x-text-input name="uniq" class="mt-1 w-full" id="uniq" type="text" autocomplete="uniq" readonly />
                                <x-input-error :messages="$errors->ProjectStoreRequest->get('uniq')" class="mt-2" />
                            </div>
                        </div>
                        <div class="py-2">
                            <x-input-label for="description" value="{{ __('Short description') }}" />
                            <x-text-input name="description" class="mt-1 w-full" id="description" type="text" autocomplete="description" />
                            <x-input-error :messages="$errors->ProjectStoreRequest->get('description')" class="mt-2" />
                        </div>

                        <div class="grid ">

                            <div class="py-2">
                                <x-input-label for="tags" value="{{ __('Tags') }}" />
                                <x-text-input name="tags" class="mt-1 w-full" id="tags" type="text" autocomplete="tags" />
                                <p class="text-gray-600 text-xs italic">Separate your tag with comma ","</p>
                                <x-input-error :messages="$errors->ProjectStoreRequest->get('tags')" class="mt-2" />
                            </div>

                            <div class="py-2">
                                <x-input-label for="status" value="Select Status" />
                                <select name="status" id="author_id" class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">-- Select Status --</option>
                                    <option value="0" >In Active</option>
                                    <option value="1">Beta</option>
                                    <option value="2">Active</option>
                                </select>
                                <x-input-error :messages="$errors->BlogStoreRequest->get('status')" class="mt-2" />
                            </div>
                        </div>

                        <div class="grid ">
                            <div class="py-2">
                                <x-input-label for="github_url" value="{{ __('Github URL') }}" />
                                <x-text-input name="github_url" class="mt-1 w-full" id="tags" type="text" autocomplete="tags" />
                                <p class="text-gray-600 text-xs italic">https://github.com/...</p>
                                <x-input-error :messages="$errors->ProjectStoreRequest->get('github_url')" class="mt-2" />
                            </div>
                        </div>





{{--                            <div class="py-2">--}}
{{--                                <x-input-label for="author_id" value="Select Author" />--}}
{{--                                <select name="author_id" id="author_id" class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">--}}
{{--                                    <option value="">-- Select an Author --</option>--}}
{{--                                    @foreach ($authors as $author)--}}
{{--                                        <option value="{{ $author->id }}" {{ old('author_id') == $author->id ? 'selected' : '' }}>--}}
{{--                                            {{ $author->name }}--}}
{{--                                        </option>--}}
{{--                                    @endforeach--}}
{{--                                </select>--}}
{{--                                <x-input-error :messages="$errors->BlogStoreRequest->get('author_id')" class="mt-2" />--}}
{{--                            </div>--}}
                        </div>

                        <x-a-button-back href="{{ route('admin.projects.index') }}">Back</x-a-button-back>
                        <x-primary-button>{{ __('Save') }}</x-primary-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <x-slot name="js">
        <script>
            $(document).ready(function(){
                $('#title').keyup(function(){
                    let title = $(this).val();
                    let uniq = title.replaceAll(" ","-").toLowerCase();
                    document.getElementById('uniq').value = uniq;
                });
            });
        </script>
        <script>
            function showPreview(event){
                if(event.target.files.length > 0){
                    let src = URL.createObjectURL(event.target.files[0]);
                    let preview = document.getElementById("preview");
                    preview.src = src;
                    preview.style.display = "block";
                }
            }
        </script>
        <script src="{{ asset('build/plugins/ck5/build/ckeditor.js') }}"></script>
        <script>
            ClassicEditor
                .create( document.querySelector( '#content' ),{
                    licenseKey: '',
                    ckfinder:{
                        uploadUrl: '{{ route("admin.blog.image_content_upload")."?_token=".csrf_token() }}'
                    },

                } )
                .catch( error => {
                    console.error( error );
                } );
        </script>
    </x-slot>
</x-app-layout>
