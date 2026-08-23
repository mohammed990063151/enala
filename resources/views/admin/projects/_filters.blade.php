{{-- حقول فلترة المشاريع (TreeLine) --}}
<div class="row mt-3">
    <div class="col-12"><h5 class="text-success"><i class="fa fa-filter"></i> تصنيف المشروع (للفلاتر)</h5></div>
    <div class="col-md-4 mb-3">
        <label class="form-label fw-bold">نوع المشروع</label>
        <select name="category" class="form-control">
            <option value="">— اختر —</option>
            <option value="residential" @selected(old('category', $project->category ?? '') === 'residential')>سكني</option>
            <option value="hotel" @selected(old('category', $project->category ?? '') === 'hotel')>فندقي / منتجعات</option>
            <option value="government" @selected(old('category', $project->category ?? '') === 'government')>حكومي / مؤسسي</option>
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label fw-bold">المدينة</label>
        <input type="text" name="city" class="form-control" value="{{ old('city', $project->city ?? '') }}" placeholder="مثال: الرياض">
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label fw-bold">نوع الخدمة</label>
        <input type="text" name="service_type" class="form-control" value="{{ old('service_type', $project->service_type ?? '') }}" placeholder="مثال: تصميم حدائق">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold">اسم العميل (للمشاريع الكبرى)</label>
        <input type="text" name="client_name" class="form-control" value="{{ old('client_name', $project->client_name ?? '') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold">المساحة</label>
        <input type="text" name="area" class="form-control" value="{{ old('area', $project->area ?? '') }}" placeholder="مثال: 2,500 م²">
    </div>
</div>
