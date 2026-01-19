<div class="card-footer border-0 bg-transparent">
 <div class="d-flex text-body-secondary-small">
    <div class="d-flex align-items-center me-3">
        <img src="/images/clock.svg" alt="clock">
        <div class="me-2">
            {{$project->created_at->diffForHumans()}}
        </div>
    </div>

    <div class="d-flex align-items-center me-3">
        <img src="/images/list-check.svg" alt="list-check">
      
    </div>

    <div class="d-flex align-items-center me-3">
       <form action="/projects/{{$project->id}}" method="POST" class="hide-submit">
            @csrf
            @method('DELETE')
            <input type="submit" class="btn btn-delete mt-2" value=""></input>
        </form>
    </div>
 </div>
</div>