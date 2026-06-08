@if (count($errors) > 0)
  <div class="alert alert-danger" style="color: #111;">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul style="color:#111 !important;">
       @foreach ($errors->all() as $error)
         <li style="color:#111 !important;">{{ $error }}</li>
       @endforeach
    </ul>
  </div>
@endif