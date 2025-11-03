<div class="col-md-12">
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Add Gambar Barang : <?=$barang->nama_barang ?></h3>

                <div class="card-tools">
                 
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <?php /*
                if ($this->session->flashdata('pesan'))
                 {
                  echo '<div class="alert alert-success alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                  <h5><i class="icon fas fa-check"></i>';
                  echo $this->session->flashdata('pesan');
                  echo '</h5></div>';
                }
                ?>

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
                echo form_open_multipart('') ?>


        <div class="row">
        <div class="col-sm-4">
          <div class="form-group">
                <label>Ket Gambar</label>
                <input name="ket" class="form-control" placeholder="Ket Gambar"
                    value="<?= set_value('ket') ?>">
            </div>
          </div>
          
          <div class="col-sm-4">
          <div class="form-group">
            <label>Gambar</label>
            <input type="file" name="gambar" id="preview_gambar" class="form-control" accept="image/*" required>
          </div>
        </div>

        <div class="col-sm-4">
          <div class="form-group">
            <label>Preview</label><br>
            <img src="<?= base_url('assets/gambar/nofoto.jpg') ?>" id="gambar_load" alt="Preview Gambar" style="max-width:200px;width:100%;height:auto;border:1px solid #ddd;padding:4px;">
          </div>
        </div>
      </div>

      <div class="form-group">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?= base_url('gambarbarang') ?>" class="btn btn-success">Kembali</a>
      </div>

            <?php echo form_close() ?>

            <hr>
        <div class="row">
          <?php foreach ($gambar as $key => $value) { ?>
             <div class="col-sm-4">
          <div class="form-group">
            <img src="<?= base_url('assets/gambarbarang/'.$value->gambar) ?>" id="gambar_load" alt="Preview Gambar" 
                 style="max-width:250px;width:100%;height:340px;border:1px solid #ddd;padding:4px;">
          </div>
          <a href="<?= base_url('#') ?>" class="btn btn-danger btn-block" style="width: 250px;"><i class=" fas fa-trash" ></i>Delete</a>
        </div>

         <?php } ?>


            </div>

            
            </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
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
