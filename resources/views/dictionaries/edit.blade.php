@extends('layouts._app_content')

@section('title', 'Edit Dictionary')

@section('content')

<style>
    .form-control {
        height: 50px; /* taller than default */
    }
    .tips-card {
        border-radius: 16px;
        background: linear-gradient(135deg, #E6F9FB, #FFFFFF);
        border: 1px solid #d3f3f7;
        box-shadow: 0 4px 16px rgba(0, 196, 216, 0.15);
        margin: 40px 0;
    }
    .tips-card .card-header {
        padding: 24px 32px 0 32px;
        background: transparent;
    }
    .tips-card .card-header h3 {
        font-size: 1.8rem;
        color: #00C4D8;
        font-weight: 700;
        display: flex;
        align-items: center;
    }
    .tips-card .card-header i {
        margin-right: 10px;
        font-size: 2rem;
    }
    .tips-card .card-body {
        padding: 24px 32px;
    }
    .tip-item {
        transition: 0.3s ease;
    }
    .tip-item:hover {
        transform: translateY(-4px);
    }
    .icon-circle {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 16px;
        flex-shrink: 0;
        color: #fff;
        font-size: 1.8rem;
    }
    .icon-blue {
        background: #00C4D8;
    }
    .icon-green {
        background: #28a745;
    }
    .tips-card h4 {
        font-size: 1.2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 6px;
    }
    .tips-card p {
        font-size: 1rem;
        color: #555;
        margin: 0;
        line-height: 1.5;
    }
</style>

<section class="global-page-header">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="block">
                    <h2>Edit Dictionary</h2>
                    <ol class="breadcrumb">
                        <li>
                            <a href="{{ route('dashboard') }}">
                                <i class="ion-ios-home"></i>
                                Home
                            </a>
                        </li>
                        <li class="active">Edit Dictionary</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container" style="max-width:600px;margin:auto;padding-top:50px;">
    <div class="card" style="border-radius:12px; box-shadow:0 8px 32px rgba(0,196,216,0.18), 0 1.5px 6px rgba(0,0,0,0.08); margin-bottom:32px;">
        <div class="card-header bg-white" style="border-radius:12px 12px 0 0; padding:24px 24px 0 24px;">
            <h2 style="color:#00C4D8; font-weight:700; font-size:22px; margin-bottom:8px;">
                <i class="bi bi-pencil-square" style="margin-right:8px;"></i> Edit Dictionary
            </h2>
            <p style="color:#666; font-size:15px;">Update your dictionary details.</p>
        </div>
        <div class="card-body" style="padding:25px;">
            <form method="POST" action="{{ route('dictionaries.update', $dictionary->id) }}">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="form-label" style="font-weight:600;">
                    Dictionary Name <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="name" name="name"
                    value="{{ old('name', $dictionary->name) }}"
                    placeholder="Enter dictionary name..." required 
                    oninvalid="this.setCustomValidity('Vui lòng nhập danh mục từ điển')"
                    oninput="this.setCustomValidity('')">
            </div>

            {{--  Chọn danh mục --}}
            <div class="mt-4">
                <label for="idCategories" class="form-label" style="font-weight:600;">
                    Category <span class="text-danger">*</span>
                </label>
                <select class="form-control" id="idCategories" name="idCategories" required
                    oninvalid="this.setCustomValidity('Vui lòng nhập danh mục từ điển')"
                    oninput="this.setCustomValidity('')">
                <option value="" disabled {{ old('idCategories', $dictionary->idCategories) ? '' : 'selected' }}>
                    -- Select category --
                </option>
                @foreach ($categories as $category)
                    <option value="{{ $category->idCategories }}"
                        {{ old('idCategories', $dictionary->idCategories) == $category->idCategories ? 'selected' : '' }}>
                        {{ $category->nameCategories }}
                    </option>
                @endforeach
            </select>
            </div>

            <div class="mt-4" style="margin-top:20px;">
                <label for="description" class="form-label" style="font-weight:600;">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3"
                        placeholder="Write a short description about this dictionary...">{{ old('description', $dictionary->description) }}</textarea>
            </div>

            <div class="form-check" style="margin-top:20px;">
                <input type="hidden" name="is_public" value="0">
                <input class="form-check-input" type="checkbox" id="is_public" name="is_public" value="1"
                    {{ old('is_public', $dictionary->is_public) == 1 ? 'checked' : '' }}>
                <label class="form-check-label" for="is_public" style="font-weight:500;">
                    Public
                </label>
                <div class="form-text">A public dictionary will be visible to all other users.</div>
            </div>

            <div class="d-flex gap-2 mt-4" style="margin-top:20px;">
                <button type="submit" class="btn btn-primary"
                        style="background:#00C4D8; font-weight:600; border-radius:2px;">
                    <i class="bi bi-save2" style="margin-right:6px;"></i> Update Dictionary
                </button>
                <a href="{{ route('author.dictionaries') }}" class="btn btn-outline-secondary" style="border-radius:8px;">
                    <i class="bi bi-arrow-left text-right"></i> Back
                </a>
            </div>
        </form>
        </div>
    </div>
</div>
@if (session('success'))
  <div class="alert alert-success" style="
      background-color:#d1e7dd;
      color:#0f5132;
      border:1px solid #badbcc;
      border-radius:6px;
      padding:12px 18px;
      margin:15px auto;
      width:85%;
      text-align:center;
      font-weight:500;
  ">
    <i class="bi bi-check-circle-fill" style="margin-right:6px;"></i>
    {{ session('success') }}
  </div>
@endif

@if (session('error'))
  <div class="alert alert-danger" style="
      background-color:#f8d7da;
      color:#842029;
      border:1px solid #f5c2c7;
      border-radius:6px;
      padding:12px 18px;
      margin:15px auto;
      width:85%;
      text-align:center;
      font-weight:500;
  ">
    <i class="bi bi-x-circle-fill" style="margin-right:6px;"></i>
    {{ session('error') }}
  </div>
@endif
@endsection
