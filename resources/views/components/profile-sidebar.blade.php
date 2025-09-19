<x-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight text-white">
            {{ __('Account Setting') }}
        </h2>
    </x-slot>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="admin-panel-card p-4 p-md-5">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="list-group sidebar-menu">
                                <a href="{{route('settings')}}" class="list-group-item list-group-item-action active">Edit Profile</a>
                                <a href="{{route('password.change')}}" class="list-group-item list-group-item-action">Password</a>
                                <a href="{{route('invoice.list')}}" class="list-group-item list-group-item-action">Invoices</a>
                                <a href="#" class="list-group-item list-group-item-action">Certificates</a>
                                <a href="{{route('chnage.email')}}" class="list-group-item list-group-item-action">Manage Email Subscription</a>
                                 {{-- <a href="#" class="list-group-item list-group-item-action">Action Log</a> --}}
                                <form action="/logout" method="POST">
                                    @csrf
                                    <button type="submit" class="list-group-item list-group-item-action logout-link">Logout</button>
                                </form>
                            </div>
                        </div>
                        {{$slot}}
                        </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>

