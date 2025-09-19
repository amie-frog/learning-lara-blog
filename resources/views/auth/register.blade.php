<x-layout>
<div class="container ">
    <div class="row">
        <div class="col-md-5 mx-auto">
            <h2 class="text-primary text-center">Register Form</h2>
            <div class="card p-5 my-5">
                <form method="post" >
                    @csrf
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="name" name="name" class="form-control mt-3" id="name"  placeholder="Enter Name" value="{{old('name')}}">
                    @error('name')
                        <p class="text-danger">{{$message}}</p>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="username">UserName</label>
                    <input type="username" name="username" class="form-control mt-3" id="username"  placeholder="Enter Username" value="{{old('username')}}">
                     @error('username')
                        <p class="text-danger">{{$message}}</p>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" class="form-control mt-3" name="email" id="email" aria-describedby="emailHelp" placeholder="Enter email" value="{{old('email')}}">
                     @error('email')
                        <p class="text-danger">{{$message}}</p>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control mt-3" name="password" id="password" placeholder="Password">
                     @error('password')
                        <p class="text-danger">{{$message}}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary mt-3">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>
</x-layout>
