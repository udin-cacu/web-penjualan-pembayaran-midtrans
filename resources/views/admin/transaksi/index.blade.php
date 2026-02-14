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
            Data Tarnsaksi
          </div>
          <div style="font-size: 12px;color: white;">
            List data Transaksi.
          </div>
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
                <th>No</th>
                <th>Nama Pembeli</th>
                <th>Produk</th>
                <th>Harga</th>
                <th>Status</th>
                <th width="25%">Opsi</th>
              </tr>
            </thead>
            <tbody>
              
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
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
                 url: "{{ route('datatransactions.data') }}",
                 dataType: "json",
                 type: "GET",
            },
            columns: [
                { data: 'no', name:'id', render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }},
                { data: 'nama', name: 'nama' },
                { data: 'product', name: 'product' },
                { data: 'price', name: 'price' },
                { data: 'status', name: 'status' },
                { 
                    render: function ( data, type, row ) {
                      
                      return '<button class="btn btn-danger btn-sm" onclick="Delete('+row.id+')"><i class="fa fa-trash"></i></button>&nbsp;&nbsp;&nbsp;<button class="btn btn-info btn-sm" onclick="Edit('+row.id+')"><i class="fa fa-edit"></i></button>';

                    }
                }
            ]
        });
    });
  


</script>


