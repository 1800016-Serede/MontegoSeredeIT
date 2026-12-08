@extends('backend.layouts.app')
@section('content')

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{Brand Information}}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('brands.store') }}" method="POST" id="aizSubmitForm">
					@csrf
					<div class="form-group mb-3">
						<label for="name">{{Name}}</label>
						<input type="text" placeholder="{{Name}}" maxlength="100" name="name" class="form-control" required>
					</div>
					<div class="form-group mb-3">
						<label for="name">{{Logo}} <small>({{ 120x80 }})</small></label>
						<div class="input-group" data-toggle="aizuploader" data-type="image">
							<div class="input-group-prepend">
									<div class="input-group-text bg-soft-secondary font-weight-medium">{{ Browse}}</div>
							</div>
							<div class="form-control file-amount">{{ Choose File }}</div>
							<input type="hidden" name="logo" class="selected-files">
						</div>
						<div class="file-preview box sm">
						</div>
						<small class="text-muted">{{ Minimum dimensions required: 120px width X 80px height. }}</small>
					</div>
					<div class="form-group mb-3">
						<label for="name">{{Meta Title}}</label>
						<input type="text" class="form-control" name="meta_title" placeholder="{{Meta Title}}">
					</div>
					<div class="form-group mb-3">
						<label for="name">{{Meta Description}}</label>
						<textarea name="meta_description" rows="5" class="form-control"></textarea>
					</div>
					<div class="form-group mb-3">
						<label for="name">{{ Meta Keywords }}</label>
						<textarea name="meta_keywords" class="resize-off form-control" placeholder="{{Keyword, Keyword}}"></textarea>
						<small class="text-muted">{{ Separate with coma }}</small>                                   
					</div>
					<div class="form-group mb-3 text-right">
						<button type="submit" class="btn btn-primary">{{Save}}</button>
					</div>
				</form>
            </div>
        </div>
    </div>
</div>

@endsection






