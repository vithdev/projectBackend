<div class="container">
    <h1 class="mt-0 mb-0">Edit Profile</h1>
    <hr>
    <div class="row">
        <!-- left column -->
        <div class="col-md-3">
            <div class="text-center">
                {{-- ✅ បង្ហាញ avatar ពិត --}}
                <img src="{{ $user->avatarUrl() }}"
                     class="avatar img-circle"
                     alt="avatar"
                     style="width:100px; height:100px; object-fit:cover; border-radius:50%;">
                <h6 class="mt-2">Upload a different photo...</h6>
            </div>
        </div>

        <!-- edit form column -->
        <div class="col-md-9 personal-info">
            <h3 class="mt-0">Personal info</h3>

            {{-- ✅ enctype សម្រាប់ file upload --}}
            <form class="form-horizontal" role="form"
                  action="{{ route('profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- ✅ Avatar Upload នៅក្នុង form --}}
                <div class="form-group">
                    <label class="col-lg-3 control-label">Profile Photo:</label>
                    <div class="col-lg-8">
                        <input name="avatar" type="file"
                               class="form-control"
                               accept="image/jpg,image/jpeg,image/png,image/webp">
                        @include('components.error-message', ['field_name' => 'avatar'])
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-lg-3 control-label">First name:</label>
                    <div class="col-lg-8">
                        <input name="first_name" class="form-control" type="text"
                               value="{{ old('first_name', $user->first_name) }}">
                        @include('components.error-message', ['field_name' => 'first_name'])
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-lg-3 control-label">Last name:</label>
                    <div class="col-lg-8">
                        <input name="last_name" class="form-control" type="text"
                               value="{{ old('last_name', $user->last_name) }}">
                        @include('components.error-message', ['field_name' => 'last_name'])
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-lg-3 control-label">Email:</label>
                    <div class="col-lg-8">
                        <input name="email" class="form-control" type="email"
                               value="{{ old('email', $user->email) }}">
                        @include('components.error-message', ['field_name' => 'email'])
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-3 control-label">Username:</label>
                    <div class="col-md-8">
                        <input readonly class="form-control" type="text"
                               value="{{ $user->username }}">
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-3 control-label">Password:</label>
                    <div class="col-md-8">
                        <input name="password" class="form-control" type="password"
                               placeholder="Leave blank to keep current password">
                        @include('components.error-message', ['field_name' => 'password'])
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-4 control-label">Confirm password:</label>
                    <div class="col-md-8">
                        <input name="password_confirmation" class="form-control" type="password">
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-3 control-label"></label>
                    <div class="col-md-8">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <span></span>
                        <a href="{{ route('dashboard') }}" class="btn btn-default">Cancel</a>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<hr>