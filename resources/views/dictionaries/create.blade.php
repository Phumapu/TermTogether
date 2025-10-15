@extends('layouts._app_content')

@section('title', 'Create New Dictionary')

@section('content')
<Style>
    .form-control {
    height: 50px; /* cao hơn mặc định */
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

}
</Style>
<section class="global-page-header">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="block">
                    <h2>Create Dictionary</h2>
                    <ol class="breadcrumb">
                        <li>
                            <a href="index.html">
                                <i class="ion-ios-home"></i>
                                Home
                            </a>
                        </li>
                        <li class="active">Create Dictionary</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container" style="max-width:600px;margin:auto;padding-top:50px;">
    <div class="card" style="border-radius:12px;box-shadow:0 8px 32px rgba(0,196,216,0.18), 0 1.5px 6px rgba(0,0,0,0.08);margin-bottom:32px;">
        <div class="card-header bg-white" style="border-radius:12px 12px 0 0;padding:24px 24px 0 24px;">
            <h2 style="color:#00C4D8;font-weight:700;font-size:22px;margin-bottom:8px;">
                <i class="bi bi-journal-plus" style="margin-right:8px;"></i> Create a New Dictionary
            </h2>
            <p style="color:#666;font-size:15px;">Create your own dictionary to manage terms effectively.</p>
        </div>
        <div class="card-body" style="padding:25px;">
            <form method="POST" action="{{ route('dictionaries.store') }}">
                @csrf

                <div>
                    <label for="name" class="form-label" style="font-weight:600;">
                        Dictionary Name <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="name" name="name"
                        placeholder="Enter dictionary name..." required
                        oninvalid="this.setCustomValidity('Vui lòng nhập tên từ điển')"
                        oninput="this.setCustomValidity('')">
                </div>

                {{-- Chọn danh mục --}}
                <div class="mt-4">
                    <label for="idCategories" class="form-label" style="font-weight:600;">
                        Category <span class="text-danger">*</span>
                    </label>
                    <select class="form-control" id="idCategories" name="idCategories" required
                            oninvalid="this.setCustomValidity('Vui lòng nhập danh mục từ điển')"
                            oninput="this.setCustomValidity('')">
                        <option value="" selected disabled>-- Select category --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->idCategories }}">{{ $category->nameCategories }}{{ $category->idCategories }}</option>
                        @endforeach
                    </select>

                </div>

                <div class="mt-4">
                    <label for="description" class="form-label" style="font-weight:600;">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"
                            placeholder="Write a short description about this dictionary..."></textarea>
                </div>

                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="is_public" name="is_public">
                    <label class="form-check-label" for="is_public" style="font-weight:500;">
                        Public
                    </label>
                    <div class="form-text">A public dictionary will be visible to all other users.</div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"
                            style="background:#00C4D8;font-weight:600;border-radius:2px;">
                        <i class="bi bi-save2" style="margin-right:6px;"></i> Create Dictionary
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary" style="border-radius:8px;">
                        <i class="bi bi-arrow-left text-right"></i> Back
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tips Section -->
<section id="tips">
  <div class="card" style="border-radius:16px; box-shadow:0 6px 24px rgba(0,196,216,0.18), 0 2px 8px rgba(0,0,0,0.12); background:#fff; border:1px solid #e5e9f0; max-width:1100px; margin:40px auto;">
      
      <!-- Header -->
      <div class="card-header bg-white" style="border-radius:16px 16px 0 0; padding:28px 40px; border-bottom:1px solid #eee;">
          <h3 class="mb-0 text-start" style="font-size:2rem; color:#00C4D8; font-weight:700;">
              <i class="bi bi-lightbulb-fill" style="margin-right:14px; font-size:2.2rem; color:#ffc107;"></i> Tips
          </h3>
      </div>

      <!-- Body -->
      <div class="card-body" style="padding:32px 48px;">
          <div class="row g-5">
              
              <!-- Tip 1 -->
              <div class="col-md-6">
                  <div class="d-flex align-items-start">
                      <div class="icon icon-circle" style="width:52px; height:52px; background:#00C4D8; display:flex; align-items:center; justify-content:center; margin-right:18px; border-radius:50%;">
                          <i class="bi bi-tag-fill" style="color:#fff; font-size:1.6rem;"></i>
                      </div>
                      <div>
                          <h4 class="mb-2" style="font-size:1.2rem; font-weight:700; color:#333;">Choose a Clear Name</h4>
                          <p class="mb-0 text-muted" style="font-size:1rem; line-height:1.5;">Use descriptive names so you can easily recognize the dictionary’s content.</p>
                      </div>
                  </div>
              </div>

              <!-- Tip 2 -->
              <div class="col-md-6">
                  <div class="d-flex align-items-start">
                      <div class="icon icon-circle" style="width:52px; height:52px; background:#28a745; display:flex; align-items:center; justify-content:center; margin-right:18px; border-radius:50%;">
                          <i class="bi bi-people-fill" style="color:#fff; font-size:1.6rem;"></i>
                      </div>
                      <div>
                          <h4 class="mb-2" style="font-size:1.2rem; font-weight:700; color:#333;">Share Publicly</h4>
                          <p class="mb-0 text-muted" style="font-size:1rem; line-height:1.5;">Mark as public so others can view and learn from your dictionary.</p>
                      </div>
                  </div>
              </div>

          </div>
      </div>
  </div>
</section>


</div>
@endsection
