<?php $page="admin-product-categories";?>
@extends('backend.layouts.app')

@section('content')
    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-xl-3 col-lg-4 theiaStickySidebar">
                    @include('admin-settings-sidebar')
                </div>
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Add New Category</h5>
                        </div>
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('admin.product-categories.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group mb-3">
                                    <label class="form-label">Category Name</label>
                                    <input type="text" placeholder="Category Name" name="name" maxlength="255" class="form-control" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Type</label>
                                    <div class="d-flex gap-3">
                                        <div class="form-check">
                                            <input type="radio" name="digital" value="0" id="typePhysical" class="form-check-input" checked>
                                            <label class="form-check-label" for="typePhysical">Physical</label>
                                        </div>
                                        <div class="form-check">
                                            <input type="radio" name="digital" value="1" id="typeDigital" class="form-check-input">
                                            <label class="form-check-label" for="typeDigital">Digital</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Parent Category</label>
                                    <select class="form-control" name="parent_id">
                                        <option value="">-- No Parent --</option>
                                    </select>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Order Level</label>
                                    <input type="number" name="order_level" class="form-control" placeholder="Order Level">
                                    <small class="text-muted">Higher number = higher priority</small>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">Create Category</button>
                                    <a href="{{ route('admin.product-categories.index') }}" class="btn btn-secondary">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
                    <div class="form-group mb-3">
                        <label class="col-form-label" for="signinSrEmail">{{Banner}}</label>
                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ Browse}}</div>
                            </div>
                            <div class="form-control file-amount">{{ Choose File }}</div>
                            <input type="hidden" name="banner" class="selected-files">
                        </div>
                        <div class="file-preview box sm">
                        </div>
                        <small class="text-muted">{{ Minimum dimensions required: 150px width X 150px height. }}</small>
                    </div>
                    <div class="form-group mb-3">
                        <label class="col-form-label" for="signinSrEmail">{{Icon}}</label>
                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ Browse}}</div>
                            </div>
                            <div class="form-control file-amount">{{ Choose File }}</div>
                            <input type="hidden" name="icon" class="selected-files">
                        </div>
                        <div class="file-preview box sm">
                        </div>
                        <small class="text-muted">{{ Minimum dimensions required: 16px width X 16px height. }}</small>
                    </div>
                    <div class="form-group mb-3">
                        <label class="col-form-label" for="signinSrEmail">{{Cover Image}}</label>
                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ Browse}}</div>
                            </div>
                            <div class="form-control file-amount">{{ Choose File }}</div>
                            <input type="hidden" name="cover_image" class="selected-files">
                        </div>
                        <div class="file-preview box sm">
                        </div>
                        <small class="text-muted">{{ Minimum dimensions required: 260px width X 260px height. }}</small>
                    </div>
                    <div class="form-group mb-3">
                        <label class="col-form-label">{{Meta Title}}</label>
                        <input type="text" class="form-control" name="meta_title" placeholder="{{Meta Title}}">
                    </div>

                    <div class="form-group mb-3">
                        <label class="col-form-label">{{Meta Description}}</label>
                        <textarea name="meta_description" rows="5" class="form-control"></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label class="col-form-label">{{Meta Keywords}}</label>
                        <textarea name="meta_keywords" class="resize-off form-control" placeholder="{{Keyword, Keyword}}"></textarea>
                        <small class="text-muted">{{ Separate with coma }}</small> 
                    </div>
                    <div class="form-group mb-3">
                        <label class="col-form-label">{{Filtering Attributes}}</label>
                        <select class="select2 form-control aiz-selectpicker" name="filtering_attributes[]" data-toggle="select2" data-placeholder="Choose ..."data-live-search="true" multiple>
                            @foreach (\App\Models\Attribute::all() as $attribute)
                                <option value="{{ $attribute->id }}">{{ $attribute->getTranslation('name') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-0 text-right">
                        <button type="submit" class="btn btn-primary">{{Save}}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')

<script type="text/javascript">
    function categoriesByType(val){
        $('.type-option').removeClass('border-primary');
        $('.type-option[data-value="'+val+'"]').addClass('border-primary');
        $('select[name="parent_id"]').html('');
        AIZ.plugins.bootstrapSelect('refresh');
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type:"POST",
            url:'{{ route('categories.categories-by-type') }}',
            data:{
               digital: val
            },
            success: function(data) {
                $('select[name="parent_id"]').html(data);
                AIZ.plugins.bootstrapSelect('refresh');
            }
        });
    }
</script>

@endsection





