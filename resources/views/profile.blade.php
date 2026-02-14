@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body d-flex flex-column justify-content-center align-items-center">
                <div class="row">
                    <div class="col-md-12">
                        <h3>Data Profile</h3>
                        <hr>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="card bg-secondary shadow-ss">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <form>
                                        <input type="hidden" id="idedit" value="{{$profile->id}}">
                                        <div class="form-group mb-3">
                                            <label class="form-control-label mb-2" for="input-username">Nama Lengkap : </label>
                                            <input type="text" id="namaedit" value="{{ $profile ? $profile->name : '' }}"
                                            class="form-control form-control-alternative edited" placeholder="Username">
                                        </div> 
                                        <div class="form-group mb-3">
                                            <label class="form-control-label mb-2" for="input-username">Email : </label>
                                            <input type="text" id="emailedit" value="{{ $profile ? $profile->email : '' }}"
                                            class="form-control form-control-alternative edited" placeholder="Username">
                                        </div> 
                                        <table width="100%">
                                            <tr>
                                                <td>
                                                    <button type="button" onclick="Update();"
                                                    class="btn btn-block btn-primary btn-sm">Update</button>
                                                </td>
                                            </tr>

                                        </table>                                       
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> 
        </div>        
    </div>
</div>
@endsection
@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    function Update(){

        /*console.log('Klik terdeteksi');*/

        $.ajax({
            type: 'POST',
            url: "{{ route('profile.update') }}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                nama: $('#namaedit').val(),
                email: $('#emailedit').val(),
                id: $('#idedit').val(),
            },
            success: function(data) {

                // alert('Berhasil');

                setTimeout(function(){ 
                    window.location.href = '/profile'; 
                }, 1000);
            },
            error: function(xhr){
                console.log(xhr.responseText);
                alert('Terjadi error');
            }
        });
    }
</script>
@endsection

