@extends('admin.admin_master')
@section('admin')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <div class="page-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Site info update</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Site info update</li>
                        </ol>
                    </nav>
                </div>

            </div>
            <!--end breadcrumb-->
            <div class="container">
                <div class="main-body">
                    <div class="row">
                        

                        <div class="col-lg-12">
                            <form method="post" action="{{ route('update.siteinfo') }}">
                                @csrf
                                <input type="hidden" name="id" value="{{ $siteinfo->id }}">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">About</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <textarea id="mytextarea" name="about">{{ $siteinfo->about }}</textarea>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Refund Policy</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <textarea id="mytextarea1" name="refund">{{ $siteinfo->refund }}</textarea>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">How to Purchase</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <textarea id="mytextarea1" name="purchase_guide">{{ $siteinfo->purchase_guide }}</textarea>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Privacy Policy</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <textarea id="mytextarea1" name="privacy">{{ $siteinfo->privacy }}</textarea>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Address</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <textarea id="mytextarea1" name="address">{{ $siteinfo->address }}</textarea>
                                            </div>
                                        </div>


                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Android App link</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="text" id="password" name="android_app_link" class="form-control"
                                                    value="{{ $siteinfo->android_app_link }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">IOS App link</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="text" id="password" name="ios_app_link" class="form-control"
                                                    value="{{ $siteinfo->ios_app_link }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Instagram link</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="text" id="password" name="instagram_link" class="form-control"
                                                    value="{{ $siteinfo->instagram_link }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Twitter link</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="text" id="password" name="twitter_link" class="form-control"
                                                    value="{{ $siteinfo->twitter_link }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Facebook link</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="text" id="password" name="facebook_link" class="form-control"
                                                    value="{{ $siteinfo->facebook_link }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Copyright Text</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="text" id="password" name="copyright_text" class="form-control"
                                                    value="{{ $siteinfo->copyright_text }}">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-3"></div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="submit" class="btn btn-primary px-4" value="Update SiteInfo" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

   <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/7.3.0/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#mytextarea',
            license_key: 'gpl',
            height: 300
        });
    </script>

    <script>
        tinymce.init({
            selector: '#mytextarea1',
            license_key: 'gpl',
            height: 300
        });
    </script>

@endsection