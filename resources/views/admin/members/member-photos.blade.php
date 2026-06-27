@extends('layouts.app')
@section('content')
<style>
    .image-container {
      position: relative;
      display: inline-block;
    }

    .image-container img {
      display: block;
      width: 100%;
      height: auto;
    }

    .image-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5); /* Semi-transparent black */
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
      font-size: 2rem;
      font-weight: bold;
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .image-container:hover .image-overlay {
      opacity: 1;
    }
    </style>
<div class="pcoded-content">
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Member Photos</h5>
                                </div>
                                <div class="card-block">
                                    <div class="row">
                                        <div class="col-sm-3">
                                            @if($member->photo)
                                            <div class="image-container">
                                                <img class="w-100" src="https://himrishtey.com/photos/photo/{{$member->photo}}">
                                                <div class="image-overlay" id="delete-photo" data-id="{{$member->id}}"><span class="feather icon-file-minus"></span></div>
                                            </div>
                                            @else
                                            <div class="image-container">
                                                <img class="w-100" src="https://himrishtey.com/img/no-image.jpg">
                                                
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <h5>Gallery Photos</h5>
                                </div>
                                <div class="card-block">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <form method="post" action="{{route('add-gallery-photo')}}"
                                                enctype="multipart/form-data">
                                                @csrf
                                                <div class="drop-zone">
                                                    <span class="drop-zone__prompt">Drop file here or click to upload
                                                    Document</span>
                                                    <input type="file" name="document" class="drop-zone__input">
                                                    <input type="hidden" name="member_id" value="{{$member->id}}">
                                                </div>
                                                <div class="text-center m-t-10 m-b-10">
                                                    <button class="btn btn-primary">Save Member</button>
                                                </div>
                                            </form>
                                        </div>
                                        @foreach($gallery as $gallery)
                                        <div class="col-sm-3">
                                            <div class="image-container">
                                                <img width="200px" height="200px" src="https://himrishtey.com/photos/photo_gallery/{{$gallery->photo}}">
                                                <div class="image-overlay" id="delete-gallery-photo" data-url="{{route('delete-gallery-photo',$gallery->id) }}"><span class="feather icon-file-minus"></span></div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).on('click','#delete-photo',function(){
        var member_id = $(this).data('id');
        if (confirm('Are you sure you want to delete this photo?')) {
            $.ajax({
                url: "{{ route('user.photo.delete',$member->id) }}",
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function (response) {
                    alert(response.success);
                    location.reload(); // Reload to reflect changes
                },
                error: function () {
                    alert('Failed to delete the photo. Please try again.');
                }
            });
        }
    });

    $(document).on('click','#delete-gallery-photo',function(){
        var url = $(this).data('url');
        if (confirm('Are you sure you want to delete this photo?')) {
            $.ajax({
                url: url,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function (response) {
                    alert(response.success);
                    location.reload(); // Reload to reflect changes
                },
                error: function () {
                    alert('Failed to delete the photo. Please try again.');
                }
            });
        }
    });

    document.querySelectorAll(".drop-zone__input").forEach((inputElement) => {
            const dropZoneElement = inputElement.closest(".drop-zone");

            dropZoneElement.addEventListener("click", (e) => {
                inputElement.click();
            });

            inputElement.addEventListener("change", (e) => {
                if (inputElement.files.length) {
                    updateThumbnail(dropZoneElement, inputElement.files[0]);
                }
            });

            dropZoneElement.addEventListener("dragover", (e) => {
                e.preventDefault();
                dropZoneElement.classList.add("drop-zone--over");
            });

            ["dragleave", "dragend"].forEach((type) => {
                dropZoneElement.addEventListener(type, (e) => {
                    dropZoneElement.classList.remove("drop-zone--over");
                });
            });

            dropZoneElement.addEventListener("drop", (e) => {
                e.preventDefault();

                if (e.dataTransfer.files.length) {
                    inputElement.files = e.dataTransfer.files;
                    updateThumbnail(dropZoneElement, e.dataTransfer.files[0]);
                }

                dropZoneElement.classList.remove("drop-zone--over");
            });
        });

        /**
         * Updates the thumbnail on a drop zone element.
         *
         * @param {HTMLElement} dropZoneElement
         * @param {File} file
         */
        function updateThumbnail(dropZoneElement, file) {
            let thumbnailElement = dropZoneElement.querySelector(".drop-zone__thumb");

            // First time - remove the prompt
            if (dropZoneElement.querySelector(".drop-zone__prompt")) {
                dropZoneElement.querySelector(".drop-zone__prompt").remove();
            }

            // First time - there is no thumbnail element, so lets create it
            if (!thumbnailElement) {
                thumbnailElement = document.createElement("div");
                thumbnailElement.classList.add("drop-zone__thumb");
                dropZoneElement.appendChild(thumbnailElement);
            }

            thumbnailElement.dataset.label = file.name;

            // Show thumbnail for image files
            if (file.type.startsWith("image/")) {
                const reader = new FileReader();

                reader.readAsDataURL(file);
                reader.onload = () => {
                    thumbnailElement.style.backgroundImage = `url('${reader.result}')`;
                };
            } else {
                thumbnailElement.style.backgroundImage = null;
            }
        }
</script>
@endsection