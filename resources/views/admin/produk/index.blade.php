<!-- INDEX ADMIN -->

@include('admin.header')
<!-- Header -->
<style>
  #customers {
    border-collapse: collapse;
    width: 100%;
  }

  #customers td, #customers th {
    border: 1px solid #ddd;
    padding: 12px 8px 12px 8px;
    font-size: 12px;
  }

  #customers tr:nth-child(even){background-color: #f2f2f2;}

  #customers th {
    padding-top: 12px;
    padding-bottom: 12px;
    text-align: left;
    background-color: #dd3343;
    color: white;
  }

  .btn:not(:last-child) {
    margin-right: .2rem;
  }

  td {
    white-space: nowrap;
  }
</style>
<div class="header bg-survey pb-8 pt-5 pt-md-8">
  <div class="container-fluid">
    <div class="header-body">
      <div class="row">
        <div class="col-12">
          <div style="font-size: 24px;font-weight: bold;color: white;">
            Data Produk
          </div>
          <div style="font-size: 12px;color: white;">
            List data Produk.
          </div>
        </div>
        <div class="col-12">
          <button onclick="Tambah();" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Tambah Produk</button>
        </div>
      </div>
      <hr>
    </div>
  </div>
</div>
<div class="container-fluid mt--9">
  <div class="row">
    <div class="col-xl-12">
      <div class="card shadow" style="padding: 1.5rem;">
        <div class="table-responsive">
          <!-- Projects table -->
          <table id="customers" class="datatables">
            <thead>
              <tr>
                <th width="25%">Opsi</th>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Deskripsi</th>
                <th>Gambar</th>
              </tr>
            </thead>
            <tbody>

            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  @include('admin.produk.modal') 
  @include('admin.footer') 
  <script type="text/javascript">

    var table = "";
    $(function() {

      table = $('.datatables').DataTable({
        pageLength: 20,
        processing: true,
        serverSide: true,
            /*columnDefs: [
                {
                    "targets": [ 0 ],
                    "visible": false
                }
            ],*/
        order: [[ 0, 'desc' ]],
        ajax:{
         url: "{{ route('dataproducts.data') }}",
         dataType: "json",
         type: "GET",
       },
       columns: [
        { data: 'no', name:'id', render: function (data, type, row, meta) {
          return meta.row + meta.settings._iDisplayStart + 1;
        }},
        { 
          render: function ( data, type, row ) {

            return '<button class="btn btn-danger btn-sm" onclick="Delete('+row.id+')"><i class="fa fa-trash"></i></button>&nbsp;&nbsp;&nbsp;<button class="btn btn-info btn-sm" onclick="Edit('+row.id+')"><i class="fa fa-edit"></i></button>&nbsp<button class="btn btn-warning btn-sm" onclick="View('+row.id+')"><i class="fa fa-eye"></i></button>';

          }
        },
        { data: 'name', name: 'name' },
        { data: 'price', name: 'price' },
        { data: 'description', name: 'description' },
        { 
          render: function ( data, type, row ) {

            return '<img class="file" width="100%" width="100%" src="/assets/gambar/'+row.image+'">';

          }
        }
      ]
    });
    });

    function Tambah(){

      $('#new').modal('show');

    }

    $("#uploadfoto").on("change", function() {

     $('.loading').attr('style','display: block');

     var formData = new FormData();
     formData.append('file', $('#uploadfoto')[0].files[0]);

     $.ajax({
      url: "{{ route('products.upload') }}",
      method:"POST",
      data: formData,
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      dataType:'JSON',
      contentType: false,
      cache: false,
      processData: false,

      success:function(data) {

       $('.loading').attr('style','display: none');

       if(data.status == '1'){

        $('.photos').html("<img width='100%' src='/assets/gambar/"+data.name+"'><hr>"); 
        $('.imgs').val(data.name);         

      } else {

        swal({
          title: "Gagal!",
          text: "Pastikan File yang Anda Upload Benar!",
          icon: "error",
          buttons: false,
          timer: 2000,
        });


      }
    }
  });

   });

    function Simpan(){

      var empty = false;
      $('input.isi, textarea.isi').each(function() {
        if ($(this).val() == '') {
          empty = true;
        }
      });
      if (empty) { 
        swal({
          text: "Isian Tidak Boleh Kosong!",
          icon: "error",
          buttons: false,
          timer: 2000,
        });

      } else {

        $.ajax({
          type: 'POST',
          url: "{{ route('products.store') }}",
          data: {
            '_token': $('input[name=_token]').val(),
            'nama': $('#nama').val(),
            'price': $('#price').val(),
            'description': $('#description').val(),
            'image': $('.imgs').val(),
          },
          success: function(data) {

            $('#new').modal('hide');

            swal({
              title: "Success",
              text: "Produk Berhasil Tersimpan",
              icon: "success",
              buttons: false,
              timer: 2000,
            });

            table.ajax.reload();

          }

        });

      }

    }

    function Delete(id){

      $('#iddel').val(id);

      $('#delete').modal('show');

    }

    function YakinDelete(){

      $('#delete').modal('hide');

      var ids = $('#iddel').val();

      $.ajax({
        type: 'POST',
        url: "{{ route('products.delete') }}",
        data: {
          '_token': $('input[name=_token]').val(),
          'id': ids,
        },
        success: function(data) {

          swal({
            title: "Success",
            text: "Produk Berhasil di Delete!",
            icon: "success",
            buttons: false,
            timer: 2000,
          });

          table.ajax.reload();

        }

      });

    }


    function Edit(id){

      $.ajax({
        type: 'POST',
        url: "{{ route('products.edit') }}",
        data: {
          '_token': $('input[name=_token]').val(),
          'id': id,
        },
        success: function(data) {

          $('#namaedit').val(data.name);
          $('#priceedit').val(data.price);
          $('#descriptionedit').val(data.description);
      //$('#imgsedit').val(data.image);
          $('#idedit').val(data.id);
          $('.photos2').html("<img width='100%' src='/assets/gambar/"+data.image+"'><hr>"); 
          $('.imgsedit').val(data.name); 

        }

      });

      $('#edit').modal('show');

    }

    $("#uploadfoto2").on("change", function() {

     $('.loading').attr('style','display: block');

     var formData = new FormData();
     formData.append('file', $('#uploadfoto2')[0].files[0]);

     $.ajax({
      url: "{{ route('products.upload2') }}",
      method:"POST",
      data: formData,
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      dataType:'JSON',
      contentType: false,
      cache: false,
      processData: false,

      success:function(data) {

       $('.loading').attr('style','display: none');

       if(data.status == '1'){

        $('.photos2').html("<img width='100%' src='/assets/gambar/"+data.name+"'><hr>"); 
        $('.imgsedit').val(data.name);         

      } else {

        swal({
          title: "Gagal!",
          text: "Pastikan File yang Anda Upload Benar!",
          icon: "error",
          buttons: false,
          timer: 2000,
        });


      }
    }
  });

   });

    function Update(){

      var empty = false;
      $('input.isiedit, textarea.isiedit').each(function() {
        if ($(this).val() == '') {
          empty = true;
        }
      });
      if (empty) { 
        swal({
          text: "Isian Tidak Boleh Kosong!",
          icon: "error",
          buttons: false,
          timer: 2000,
        });

      } else {

        $.ajax({
          type: 'POST',
          url: "{{ route('products.update') }}",
          data: {
            '_token': $('input[name=_token]').val(),
            'nama': $('#namaedit').val(),
            'price': $('#priceedit').val(),
            'description': $('#descriptionedit').val(),
            'image': $('.imgsedit').val(),
            'id': $('#idedit').val(),
          },
          success: function(data) {


            $('#edit').modal('hide');

            swal({
              title: "Success",
              text: "Produk Berhasil Di Update",
              icon: "success",
              buttons: false,
              timer: 2000,
            });

            table.ajax.reload();

          }

        });

      }

    }

    function View(id) {

      $('#lihatnya').modal('show');

      $.ajax({
        type: 'POST',
        url: "{{ route('products.view') }}",
        data: {
          '_token': $('input[name=_token]').val(),
          'id': id,
        },
        success: function(data) {

          var nama = data[0]['name'];
          var price = data[0]['price'];
          var description = data[0]['description'];

          $('#namaview').html(nama);
          $('#priceview').html(price);
          $('#descriptionview').html(description);
          $('.photos3').html("<img width='100%' height='100%' src='/assets/gambar/"+data[0]['image']+"'>");

        }

      });

    }

  </script>


