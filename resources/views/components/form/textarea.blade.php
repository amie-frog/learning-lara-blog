@props(['name','value'=>''])

<x-form.label name="{{$name}}">
<textarea name="{{$name}}" id="{{$name}}" rows="20" class="form-control form-control-lg rounded editor" placeholder="Write your blog post here...">{{ old($name,$value) }}</textarea>
 @error($name)
 <p class="text-danger small mt-1">{{ $message }}</p>
@enderror
</x-form.label>

