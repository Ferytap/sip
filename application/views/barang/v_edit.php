<div class="col-md-12">
  <!-- general form elements disabled -->
  <div class="card card-primary">
    <div class="card-header">
      <h3 class="card-title">Form Edit Barang</h3>
    </div>

    <div class="card-body">
      <?php 
      // nontifikasi form kosong  
      echo validation_errors('<div class="alert alert-info alert-danger alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;
                  </button>
                  <h5><i class="icon fas fa-info"></i>','</h5> </div>');
       // nontifikasi gagal upload gambar
       if (isset($error_upload)){
        echo '<div class="alert alert-info alert-danger alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;
                  </button>
                  <h5><i class="icon fas fa-info"></i>'.$error_upload. '</h5> </div>';
       } 
       
       



      echo form_open_multipart('barang/edit/'.$barang->id_barang) ?>
      <div class="form-group">
        <label>Nama Barang</label>
        <input name="nama_barang" class="form-control" placeholder="Nama Barang"
               value="<?= $barang->nama_barang ?>">
      </div>

      <div class="row">
        <div class="col-sm-6">
          <div class="form-group">
            <label>Kategori</label>
            <select name="id_kategori" class="form-control">
              <option value="<?= $barang->id_kategori?>"> <?= $barang->nama_kategori?></option>
              <?php foreach ($kategori as $key => $value) { ?>
                <option value="<?= $value->id_kategori ?>"><?= $value->nama_kategori ?></option>
              <?php } ?>
            </select>
          </div>
        </div>

        <div class="col-sm-6">
          <div class="form-group">
            <label>Harga</label>
            <input name="harga" class="form-control" placeholder="Harga Barang"
                   value="<?= $barang->harga?>">
          </div>
        </div>
      </div>

      <div class="form-group">
        <label>Deskripsi Barang</label>
        <textarea name="deskripsi" class="form-control" rows="5" placeholder="Deskripsi Barang">
          <?=$barang->deskripsi?></textarea>
      </div>

      <div class="row">
        <div class="col-sm-6">
          <div class="form-group">
            <label>Ganti Gambar</label>
            <input type="file" name="gambar" id="preview_gambar" class="form-control" accept="image/*" >
          </div>
        </div>

        <div class="col-sm-6">
          <div class="form-group">
            <label>Preview</label><br>
            <img src="<?= base_url('assets/gambar/'.$barang->gambar) ?>" id="gambar_load" alt="Preview Gambar" style="max-width:400px;width:100%;height:auto;border:1px solid #ddd;padding:4px;">
          </div>
        </div>
      </div>

      <div class="form-group">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?= base_url('barang') ?>" class="btn btn-success">Kembali</a>
      </div>

      <?php echo form_close() ?>
    </div>
  </div>
</div>

<script>

function bacaGambar(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) {
      $('#gambar_load').attr('src', e.target.result);
    };
    reader.readAsDataURL(input.files[0]);
  }
}

// Event saat input file berubah
$('#preview_gambar').on('change', function() {
  bacaGambar(this);
});
</script>
