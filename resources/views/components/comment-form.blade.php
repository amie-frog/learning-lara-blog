<x-card-wrapper class="bg-secondary">
     <form action="/blog/{{$blog->slug}}/comments" method="post">
        @csrf
        
             <div class="mb-3">
                <textarea name="body" id="" cols="10" rows="5" placeholder="Write your comment here..." class="form-control text-black border border-0"></textarea>
                @error('body')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>

            <div class="d-flex justify-content-end">
                 <button type="submit" class="btn btn-primary">Submit</button>
            </div>
    </form>
           </x-card-wrapper>
