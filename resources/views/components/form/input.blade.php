@props(['name','type'=>'text', 'value'=>''])
<x-form.label name={{$name}}>
<input type="{{$type}}" name="{{$name}}" id="{{$name}}" class="form-control form-control-lg rounded" placeholder="Enter blog {{$name}}"

 @if($type !== 'file') value="{{ old($name,$value) }}" @endif
>
 @error($name)
 <p class="text-danger small mt-1">{{ $message }}</p>
 @enderror
</x-form.label>


