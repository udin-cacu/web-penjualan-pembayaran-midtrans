   <!-- Modal Tambah Data -->
   <div class="modal fade" id="new" tabindex="-1" role="dialog" aria-labelledby="exampleModalMessageTitle" aria-hidden="true">
   	<div class="modal-dialog modal-dialog-centered" role="document">
   		<div class="modal-content">
   			<div class="modal-header">
   				<h5 class="modal-title" id="exampleModalLabel">Tambah Produk</h5>

   			</button>
   		</div>
   		<div class="modal-body">

   			<div class="form-group">
   				<label for="recipient-name" class="col-form-label">Nama Produk</label>
   				<input type="text" class="form-control" id="nama">
   			</div>

   			<div class="form-group">
   				<label for="recipient-name" class="col-form-label">Harga Produk</label>
   				<textarea class="form-control" id="price"></textarea>
   			</div>

   			<div class="form-group">
   				<label for="recipient-name" class="col-form-label">Deskripsi</label>
   				<textarea class="form-control" id="description"></textarea>
   			</div>

   			<div class="form-group" align="left" id="upload">
   				<label>Upload Gambar</label>
   				<div class="photos"></div>
   				<input class="imgs" type="hidden">
   				<div onclick="$('#uploadfoto').click();" class="card-body"
   				style="height: 100px;padding-top: 2.2rem;" align="center">
   				<button class="btn btn-warning btn-block">
   					<i style="font-size:30px;color: #c5c5c5;" class="fa fa-camera"></i>
   				</button>
   			</div>
   			<input id="uploadfoto" name="file" type="file" style="display:none;"/>
   		</div>

   	</div>
   	<div class="modal-footer tombol">
   		<table width="100%">
   			<tr>
   				<td>
   					<button type="button" class="btn btn-absen btn-block ml-auto" data-dismiss="modal">Batal</button> 
   				</td>
   				<td width="5%">
   					&nbsp;
   				</td>
   				<td>
   					<button type="button" onclick="Simpan();" class="btn btn-block btn-success ml-auto menusxx">Tambah</button> 
   				</td>
   			</tr> 
   		</table>
   	</div>
   </div>
</div>
</div>
</div>


<!-- Delete -->
<div class="modal fade" id="delete" tabindex="-1" role="dialog" aria-labelledby="modal-default" aria-hidden="true">
	<div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
		<div class="modal-content">

			<div class="modal-header">
				<h3 class="modal-title" id="modal-title-default"> </h3>

			</div>

			<div class="modal-body"  style="padding-bottom: 0px;padding-top: 0px;">
				<div class="row content">
					<div class="col-12">
						<table width="100%">
							<tr>
								<td align="center">
									<img width="50%" src="/assets/content/img/theme/info.png">
								</td>
							</tr>
						</table>

					</div>
					<hr>
					<div class="col-12">
						<div style="font-size: 18px; color: #dd3343;">
							<b>DELETE PRODUK</b>
						</div>
						<div style="font-size: 12px;" >
							Anda Yakin akan Delete Produk ini?
						</div>
						<input type="hidden" id="iddel">
					</div>
				</div>
			</div>

			<div class="modal-footer tombol">
				<table width="100%">
					<tr>
						<td>
							<button type="button" class="btn btn-secondary btn-block ml-auto" data-dismiss="modal">Tidak</button> 
						</td>
						<td width="5%">
							&nbsp;
						</td>
						<td>
							<button type="button" onclick="YakinDelete()" class="btn btn-block btn-absen ml-auto menusxx">Yakin</button> 
						</td>
					</tr> 
				</table>
			</div>
		</div>
	</div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="edit" tabindex="-1" role="dialog" aria-labelledby="exampleModalMessageTitle" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Edit Produk</h5>
			</button>
		</div>
		<div class="modal-body">
			<input type="hidden" id="idedit">
			<div class="form-group">
				<label for="recipient-name" class="col-form-label">Nama Produk</label>
				<input type="text" class="form-control" id="namaedit">
			</div>

			<div class="form-group">
				<label for="recipient-name" class="col-form-label">Harga Produk</label>
				<textarea class="form-control" id="priceedit"></textarea>
			</div>

			<div class="form-group">
				<label for="recipient-name" class="col-form-label">Deskripsi</label>
				<textarea class="form-control" id="descriptionedit"></textarea>
			</div>

			<div class="form-group" align="left" id="upload">
				<label>Upload Gambar</label>
				<div class="photos2"></div>
				<input class="imgsedit" type="hidden">
				<div onclick="$('#uploadfoto2').click();" class="card-body"
				style="height: 100px;padding-top: 2.2rem;" align="center">
				<button class="btn btn-warning btn-block">
					<i style="font-size:30px;color: #c5c5c5;" class="fa fa-camera"></i>
				</button>
			</div>
			<input id="uploadfoto2" name="file" type="file" style="display:none;"/>
		</div>

	</div>
	<div class="modal-footer tombol">
		<table width="100%">
			<tr>
				<td>
					<button type="button" class="btn btn-absen btn-block ml-auto" data-dismiss="modal">Batal</button> 
				</td>
				<td width="5%">
					&nbsp;
				</td>
				<td>
					<button type="button" onclick="Update();" class="btn btn-block btn-success ml-auto menusxx">Update</button> 
				</td>
			</tr> 
		</table>
	</div>
</div>
</div>
</div>
</div>

<div class="modal fade" id="lihatnya" tabindex="-1" role="dialog" aria-labelledby="modal-default"
aria-hidden="true">
<div class="modal-dialog modal-md modal-dialog-centered modal-" role="document">
	<div class="modal-content">

		<div class="modal-header">
			<div class="col-6">
				<h3 class="modal-title" id="modal-title-default">Detail Produk</h3>
			</div>
		</div>

		<div class="modal-body" style="padding-bottom: 0px;padding-top: 0px;">
			<div class="row">
				<div class="col-12">
					<div class="photos3"></div>
					<hr>
					<label>Nama Produk</label>
					<br>
					<div style="font-size: 17px;font-weight: bold;" id="namaview"></div>
					<hr>
					<label>Harga Produk</label>
					<br>
					<div style="font-size: 17px;font-weight: bold;" id="priceview"></div>
					<hr>
					<label>Description</label>
					<br>
					<div style="font-size: 17px;font-weight: bold;" id="descriptionview"></div>
					<hr>                  

				</div>

			</div>
		</div>

		<div class="modal-footer tombolnya2">
			<table width="100%">
				<tr>
					<td>
						<button type="button" class="btn btn-secondary btn-block ml-auto"
						data-dismiss="modal">Tutup</button>
					</td>
					<td width="5%">
						&nbsp;
					</td>
				</tr>
			</table>
		</div>
	</div>
</div>
</div>