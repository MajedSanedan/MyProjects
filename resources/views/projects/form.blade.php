 <div class="mb-3">
     <label for="title" class="form-label">العنوان</label>
     <input type="text" class="form-control" @error('title') is-invalid @enderror id="title" name="title" value="{{$project->title?? ''}}" required>
     @error('title')
         <div class="invalid-feedback">{{ $message }}</div>
     @enderror
 </div>
 <div class="mb-3">
     <label for="description" class="form-label">الوصف</label>
     <textarea class="form-control" @error('description') is-invalid @enderror id="description" name="description" rows="15">{{$project->description?? ''}}</textarea>
     @error('description')
         <div class="invalid-feedback">{{ $message }}</div>
     @enderror
 </div>
