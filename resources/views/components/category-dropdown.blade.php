{{-- <div>
    <!-- The whole future lies in uncertainty: live immediately. - Seneca -->
</div> --}}


<div class="dropdown">
        <button class="btn btn-outline-primary p-1 rounded-pill dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        {{isset($currentCategories) ? $currentCategories->name : 'Filter By Category'}}
        </button>
        <ul class="dropdown-menu">
            <a  class="dropdown-item" href="/">all</a>
            @foreach ($categories as $c)
                <li><a class="dropdown-item" href="/?category={{$c->slug}}{{request('username')?'&username='.request('username'): ''}}{{request('search')?'&search='.request('search'):''}}">{{$c->name}}</a></li>
            @endforeach


  </ul>
</div>
