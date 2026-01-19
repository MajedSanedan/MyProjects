 <div class="mb-3">
     <label for="title" class="form-label">العنوان</label>
     <input type="text" class="form-control" id="title" name="title" value="{{$project->title?? ''}}" required>
 </div>
 <div class="mb-3">
     <label for="description" class="form-label">الوصف</label>
     <textarea class="form-control" id="description" name="description" rows="15">{{$project->description?? ''}}</textarea>
 </div>
