<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Dashboard
    </h1>
    <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active">Dashboard</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      
      <!-- Removed: Penerimaan Hari Ini, Pengeluaran Hari Ini -->
      
      <!-- fix for small devices only -->
      <div class="clearfix visible-sm-block"></div>

      

      <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box">
          <span class="info-box-icon bg-teal"><i class="fa fa-archive"></i></span>
          <div class="info-box-content">
            <span class="info-box-text dash-text">Saldo Raya Langsep</span>
            <span class="info-box-number"><?php echo 'Rp. ' . number_format($saldo_langsep, 0, ',', '.') ?></span>
          </div>
        </div>
      </div>
      <!-- /.col -->

      <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box">
          <span class="info-box-icon bg-purple"><i class="fa fa-archive"></i></span>
          <div class="info-box-content">
            <span class="info-box-text dash-text">Saldo Citandui</span>
            <span class="info-box-number"><?php echo 'Rp. ' . number_format($saldo_citandui, 0, ',', '.') ?></span>
          </div>
        </div>
      </div>
      <!-- /.col -->
      
    </div>

    <div class="row" style="margin-top:15px;">
      <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box">
          <span class="info-box-icon bg-green"><i class="fa fa-plus"></i></span>
          <div class="info-box-content">
            <span class="info-box-text dash-text">Penerimaan Semua</span>
            <span class="info-box-number"><?php echo 'Rp. ' . number_format($total_penerimaan_all, 0, ',', '.') ?></span>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box">
          <span class="info-box-icon bg-red"><i class="fa fa-minus"></i></span>
          <div class="info-box-content">
            <span class="info-box-text dash-text">Pengeluaran Semua</span>
            <span class="info-box-number"><?php echo 'Rp. ' . number_format($total_pengeluaran_all, 0, ',', '.') ?></span>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box">
          <span class="info-box-icon bg-green"><i class="fa fa-plus-square"></i></span>
          <div class="info-box-content">
            <span class="info-box-text dash-text">Penerimaan Citandui</span>
            <span class="info-box-number"><?php echo 'Rp. ' . number_format($total_debit_citandui, 0, ',', '.') ?></span>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box">
          <span class="info-box-icon bg-green"><i class="fa fa-plus-square"></i></span>
          <div class="info-box-content">
            <span class="info-box-text dash-text">Penerimaan Raya Langsep</span>
            <span class="info-box-number"><?php echo 'Rp. ' . number_format($total_debit_langsep, 0, ',', '.') ?></span>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box">
          <span class="info-box-icon bg-red"><i class="fa fa-minus-square"></i></span>
          <div class="info-box-content">
            <span class="info-box-text dash-text">Pengeluaran Citandui</span>
            <span class="info-box-number"><?php echo 'Rp. ' . number_format($total_kredit_citandui, 0, ',', '.') ?></span>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box">
          <span class="info-box-icon bg-red"><i class="fa fa-minus-square"></i></span>
          <div class="info-box-content">
            <span class="info-box-text dash-text">Pengeluaran Raya Langsep</span>
            <span class="info-box-number"><?php echo 'Rp. ' . number_format($total_kredit_langsep, 0, ',', '.') ?></span>
          </div>
        </div>
      </div>
    </div>

    <!-- Transaction History Table: unified tables without edit/delete -->
    <div class="row" style="margin-top:15px;">
      <div class="col-md-12">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-history"></i> Riwayat Transaksi</h3>
            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
              <a href="<?php echo site_url('daily_reset/manual'); ?>" class="btn btn-xs btn-success" title="Jalankan Reset Manual">
                <i class="fa fa-refresh"></i> Reset Manual
              </a>
            </div>
          </div>
          <div class="box-body">
            <?php if (!empty($transaction_history)): ?>
              <?php
                // Flatten details across days for unified tables
                $penerimaanRows = array();
                $pengeluaranRows = array();
                foreach ($transaction_history as $history) {
                  $tgl = date('d F Y', strtotime($history->transaction_date));
                  if (!empty($history->penerimaan_details)) {
                    foreach ($history->penerimaan_details as $d) {
                      $penerimaanRows[] = (object) array(
                        'tanggal' => $tgl,
                        'cabang' => $d->debit_branch,
                        'keterangan' => $d->debit_desc,
                        'nilai' => $d->debit_value,
                        'lampiran' => isset($d->debit_attachment) ? $d->debit_attachment : ''
                      );
                    }
                  }
                  if (!empty($history->pengeluaran_details)) {
                    foreach ($history->pengeluaran_details as $d) {
                      $pengeluaranRows[] = (object) array(
                        'tanggal' => $tgl,
                        'cabang' => $d->kredit_branch,
                        'keterangan' => $d->kredit_desc,
                        'nilai' => $d->kredit_value,
                        'lampiran' => isset($d->kredit_attachment) ? $d->kredit_attachment : ''
                      );
                    }
                  }
                }
              ?>

              <div class="row">
                <div class="col-md-6">
                  <h4><i class="fa fa-plus text-success"></i> Penerimaan</h4>
                  <div class="table-responsive">
                    <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Tanggal</th>
                          <th>Cabang</th>
                          <th>Keterangan</th>
                          <th>Penerimaan (Rp.)</th>
                          <th>Lampiran</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if (!empty($penerimaanRows)): $i=1; foreach ($penerimaanRows as $row): ?>
                          <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $row->tanggal; ?></td>
                            <td><?php echo $row->cabang; ?></td>
                            <td><?php echo $row->keterangan; ?></td>
                            <td><?php echo 'Rp. ' . number_format($row->nilai, 0, ',', '.'); ?></td>
                            <td>
                              <?php if (!empty($row->lampiran)): ?>
                                <a href="<?php echo base_url('uploads/debit/' . $row->lampiran); ?>" target="_blank" class="btn btn-xs btn-info"><i class="fa fa-paperclip"></i> Lihat</a>
                              <?php else: echo '-'; endif; ?>
                            </td>
                          </tr>
                        <?php endforeach; else: ?>
                          <tr><td colspan="6" class="text-muted">Tidak ada data.</td></tr>
                        <?php endif; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
                <div class="col-md-6">
                  <h4><i class="fa fa-minus text-danger"></i> Pengeluaran</h4>
                  <div class="table-responsive">
                    <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Tanggal</th>
                          <th>Cabang</th>
                          <th>Keterangan</th>
                          <th>Pengeluaran (Rp.)</th>
                          <th>Lampiran</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if (!empty($pengeluaranRows)): $i=1; foreach ($pengeluaranRows as $row): ?>
                          <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $row->tanggal; ?></td>
                            <td><?php echo $row->cabang; ?></td>
                            <td><?php echo $row->keterangan; ?></td>
                            <td><?php echo 'Rp. ' . number_format($row->nilai, 0, ',', '.'); ?></td>
                            <td>
                              <?php if (!empty($row->lampiran)): ?>
                                <a href="<?php echo base_url('uploads/kredit/' . $row->lampiran); ?>" target="_blank" class="btn btn-xs btn-info"><i class="fa fa-paperclip"></i> Lihat</a>
                              <?php else: echo '-'; endif; ?>
                            </td>
                          </tr>
                        <?php endforeach; else: ?>
                          <tr><td colspan="6" class="text-muted">Tidak ada data.</td></tr>
                        <?php endif; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            <?php else: ?>
              <div class="alert alert-info">
                <i class="fa fa-info-circle"></i> Belum ada riwayat transaksi.
                <a href="<?php echo site_url('daily_reset/manual'); ?>" class="btn btn-xs btn-primary">Jalankan Reset Manual</a>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6">
       <div class="box box-info">
        <div class="box-header with-border">
          <h3 class="box-title">Informasi</h3>

          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
            </button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
          </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body">

            <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
              <!-- Indicators --> 
              <ol class="carousel-indicators ind"> 
                <li data-target="#carousel-example-generic" data-slide-to="0" class="active"></li> 
                <li data-target="#carousel-example-generic" data-slide-to="1"></li> 
                <li data-target="#carousel-example-generic" data-slide-to="2"></li> 
              </ol> 
              <!-- Wrapper for slides --> 
              <div class="carousel-inner"> 
                <?php
                $i = 1;
                foreach ($information as $row):
                  ?>
                  <div class="item <?php echo ($i == 1) ? 'active' : ''; ?>"> 
                    <div class="row"> 
                        <div class="adjust1"> 
                            <div class="caption"> 
                              <p class="text-info lead adjust2"><?php echo $row['information_title'] ?></p>  
                              <blockquote class="adjust2"> <p><?php echo strip_tags(character_limiter($row['information_desc'], 250)) ?></p> 
                              </blockquote> 
                          </div> 
                        </div> 
                    </div> 
                  </div> 
                  <?php
                  $i++;
                endforeach;
                ?>
              </div> <!-- Controls --> 
              <a class="left carousel-control" href="#carousel-example-generic" data-slide="prev"> 
                <span class="glyphicon glyphicon-chevron-left" style="font-size:20px"></span> </a> 
                <a class="right carousel-control" href="#carousel-example-generic" data-slide="next"> 
                  <span class="glyphicon glyphicon-chevron-right" style="font-size:20px"></span> 
                </a> 
              </div> 
            </div>

        </div>
        <!-- /.box -->
      </div>
      <!-- /.col -->

      <div class="col-md-6">
        <div class="box box-info">
          <div class="box-header with-border">
            <h3 class="box-title">Kalender</h3>
            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
              </button>
              <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
            </div>
          </div>
          <div class="box-body">

            <div id="calendar"></div>
          </div>
        </div>
      </div>
    </div>
    <!-- row -->



  </section>
  <!-- /.content -->
</div>

<div class="modal fade in" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <?php echo form_open(current_url()); ?>
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="addModalLabel">Tambah Agenda</h4>
      </div>
      <div class="modal-body">
        <input type="hidden" name="add" value="1">
        <label>Tanggal*</label>
        <p id="labelDate"></p>
        <input type="hidden" name="date" class="form-control" id="inputDate">
        <label >Keterangan*</label>
        <textarea name="info" id="inputDesc" class="form-control"></textarea><br />
      </div>
      <div class="modal-footer">
        <button type="submit" id="btnSimpan" class="btn btn-success">Simpan</button>
      </div>
    </div>
    <?php echo form_close(); ?>
  </div>
</div>

<div class="modal fade" id="delModal" tabindex="-1" role="dialog" aria-labelledby="delModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <?php echo form_open(current_url()); ?>
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="delModalLabel">Hapus Hari Libur</h4>
      </div>
      <div class="modal-body">
        <input type="hidden" name="del" value="1">
        <input type="hidden" name="id" id="idDel">
        <label>Tahun</label>
        <p id="showYear"></p>
        <label>Tanggal</label>
        <p id="showDate"></p>
        <label >Keterangan*</label>
        <p id="showDesc"></p>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-danger">Hapus</button>
      </div>
    </div>
    <?php echo form_close(); ?>
  </div>
</div>

<script type="text/javascript">
  $('#calendar').fullCalendar({
    header: {
      left: 'prev,next today',
      center: 'title',
      right: 'prevYear,nextYear',
    },
    
    events: "<?php echo site_url('manage/dashboard/get');?>",

    dayClick: function(date, jsEvent, view) {

      var tanggal = date.getDate();
      var bulan = date.getMonth()+1;
      var tahun = date.getFullYear();
      var fullDate = tahun + '-' + bulan + '-' + tanggal;

      $('#addModal').modal('toggle');
      $('#addModal').modal('show');

      $("#inputDate").val(fullDate);
      $("#labelDate").text(fullDate);
      $("#inputYear").val(date.getFullYear());
      $("#labelYear").text(date.getFullYear());
    },

    eventClick: function(calEvent, jsEvent, view) {
      $("#delModal").modal('toggle');
      $("#delModal").modal('show');
      $("#idDel").val(calEvent.id);
      $("#showYear").text(calEvent.year);

      var tgl = calEvent.start.getDate();
      var bln = calEvent.start.getMonth()+1;
      var thn = calEvent.start.getFullYear();

      $("#showDate").text(tgl+'-'+bln+'-'+thn);
      $("#showDesc").text(calEvent.title);
    }


  });

  $("#inputDesc").on('change keyup focus input propertychange', function(){
    var desc = $("#inputDesc").val();
    if (desc.trim().length > 0) {
      $("#btnSimpan").removeClass('disabled');
    }else{
      $("#btnSimpan").addClass('disabled');
    }
  })

  $("#closeModal").click(function(){
    $("#inputDesc").val('');
    $("#btnSimpan").addClass('disabled');
  });

</script>  