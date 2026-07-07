<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-6">
        <?= form_open('buy', 'class="row g-3"') ?>

<?= form_hidden('username', session()->get('username')) ?>

<?= form_input([
    'type' => 'hidden', 
    'name' => 'total_harga', 
    'id' => 'total_harga']) ?>

<div class="col-12">
    <?= form_label('Nama', 'nama', ['class' => 'form-label']) ?>
    <?= form_input([
        'name'     => 'nama',
        'id'       => 'nama',
        'class'    => 'form-control',
        'value'    => session()->get('username'),
        'readonly' => true]) ?>
</div>
<div class="col-12">
    <?= form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>
    <?= form_input([
        'name'  => 'alamat',
        'id'    => 'alamat',
        'class' => 'form-control']) ?>
</div> 
<div class="col-12"> 
    <?= form_label('Kelurahan', 'kelurahan', ['class' => 'form-label']) ?>
    <?= form_dropdown('kelurahan', [], '', ['id' => 'kelurahan', 'class' => 'form-control']) ?>
</div>
<div class="col-12"> 
    <?= form_label('Layanan', 'layanan', ['class' => 'form-label']) ?> 
    <?= form_dropdown('layanan', [], '', ['id' => 'layanan', 'class' => 'form-control']) ?>
</div>
<div class="col-12">
    <?= form_label('Ongkir', 'ongkir', ['class' => 'form-label']) ?>
    <?= form_input([
        'name'     => 'ongkir',
        'id'       => 'ongkir',
        'class'    => 'form-control',
        'readonly' => true]) ?>
</div>
<div class="col-12">
    <?= form_label('Kode Voucher', 'voucher_code', ['class' => 'form-label']) ?>

    <?= form_input([
        'name'        => 'voucher_code',
        'id'          => 'voucher_code',
        'class'       => 'form-control',
        'placeholder' => 'Masukkan kode voucher'
    ]) ?>

    <small class="text-muted">
        Tersedia:
        <strong>PROMO2025</strong> (10%),
        <strong>PROMO2026</strong> (15%),
        <strong>AKHIRTAHUN</strong> (25%)
    </small>
</div>

<div class="col-12">
    <?= form_submit(
        'submit',
        'Buat Pesanan',
        ['class' => 'btn btn-primary']) ?>
</div>

<?= form_close() ?> 
    </div>
    <div class="col-lg-6">
        <table class="table">
  <thead>
      <tr>
          <th scope="col">Nama</th>
          <th scope="col">Harga</th>
          <th scope="col">Jumlah</th>
          <th scope="col">Sub Total</th>
      </tr>
  </thead>
  <tbody>
      <?php 
      if (!empty($items)) :
          foreach ($items as $index => $item) :
      ?>
              <tr>
                  <td><?= $item['name'] ?></td>
                  <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                  <td><?= $item['qty'] ?></td>
                  <td><?= number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
              </tr>
      <?php
          endforeach;
      endif;
      ?>
    <tr>
        <td colspan="2"></td>
        <td>Subtotal</td>
        <td><?= number_to_currency($total, 'IDR') ?></td>
    </tr>

    <tr>
        <td colspan="2"></td>
        <td class="text-danger">
            Diskon Voucher
        </td>
        <td class="text-danger">
            - <span id="diskonVoucher">
                <?= number_to_currency($diskon_voucher, 'IDR') ?>
            </span>
        </td>
    </tr>

    <tr>
        <td colspan="2"></td>
        <td>Biaya Jasa</td>
        <td>
            <span id="biayaJasa">
                <?= number_to_currency($biaya_jasa, 'IDR') ?>
            </span>
        </td>
    </tr>

    <tr>
        <td colspan="2"></td>
        <td class="text-success">
            Free Mouse
        </td>
        <td class="text-success">
            - <span id="freeMouse">
                <?= number_to_currency($free_mouse, 'IDR') ?>
            </span>
        </td>
    </tr>

    <tr class="table-info">
        <td colspan="2"></td>
        <td class="text-primary fw-bold">
            Subtotal <br>
            (+Jasa - Voucher - Free Mouse)
        </td>
        <td class="fw-bold">
            <span id="subtotalAkhir">
                <?= number_to_currency(
                    $total + $biaya_jasa - $diskon_voucher - $free_mouse,
                    'IDR'
                ) ?>
            </span>
        </td>
    </tr>

    <tr class="table-light">
        <td colspan="2"></td>
        <td class="fw-bold">
            Grand Total <br>
            (incl. Ongkir)
        </td>
        <td class="fw-bold">
            <span id="total">
                <?= number_to_currency(
                    $total + $biaya_jasa - $diskon_voucher - $free_mouse,
                    'IDR'
                ) ?>
            </span>
        </td>
    </tr>
  </tbody>
</table>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script>
$(document).ready(function() {
let ongkir = 0;
let subtotal = <?= $total ?>;

let biayaJasa = <?= $biaya_jasa ?>;
let diskonVoucher = <?= $diskon_voucher ?>;
let freeMouse = <?= $free_mouse ?>;

function hitungTotal() {

    let subtotalAkhir =
        subtotal
        + biayaJasa
        - diskonVoucher
        - freeMouse;

    let grandTotal = subtotalAkhir + ongkir;

    $("#ongkir").val(ongkir);

    $("#biayaJasa").text(
        "IDR " + biayaJasa.toLocaleString('id-ID')
    );

    $("#diskonVoucher").text(
        "IDR " + diskonVoucher.toLocaleString('id-ID')
    );

    $("#freeMouse").text(
        "IDR " + freeMouse.toLocaleString('id-ID')
    );

    $("#subtotalAkhir").text(
        "IDR " + subtotalAkhir.toLocaleString('id-ID')
    );

    $("#total").text(
        "IDR " + grandTotal.toLocaleString('id-ID')
    );

    $("#total_harga").val(grandTotal);
}
	$('#kelurahan').select2({
	    placeholder: 'Cari daerah tujuan',
	    minimumInputLength: 3,
        ajax: {
    url: '<?= site_url('ajax/destinations') ?>',
    dataType: 'json',
    delay: 300,
    data: function(params) {
        return {
            q: params.term
        };
    },
    processResults: function(data) {
        return data;
    },
    cache: true
} 
	});
$("#kelurahan").on('change', function () {
    let id_kelurahan = $(this).val();

    $("#layanan").empty();
    ongkir = 0;
    hitungTotal();

    console.log(id_kelurahan);

    $.ajax({
        url: "<?= site_url('ajax/costs') ?>",
        dataType: "json",
        data: {
            destination: id_kelurahan
        },
        success: function (data) {

    data.forEach(function (item) {
        $("#layanan").append(
            $('<option>', {
                value: item.cost,
                text: `${item.description} (${item.service}) : estimasi ${item.etd}`
            })
        );
    });

}
});

});

$("#layanan").on('change', function () {

    ongkir = parseInt($(this).val()) || 0;

    hitungTotal();
});

$("#voucher_code").on("change", function () {

    $.ajax({
        url: "<?= site_url('cek-voucher') ?>",
        type: "POST",
        dataType: "json",
        data: {
            voucher: $(this).val(),
            total: subtotal
        },
        success: function(res){

            biayaJasa = parseFloat(res.biaya_jasa);
            diskonVoucher = parseFloat(res.diskon_voucher);
            freeMouse = parseFloat(res.free_mouse);

            $("#biaya_jasa").text("IDR " + biayaJasa.toLocaleString('id-ID'));
            $("#diskon_voucher").text("- IDR " + diskonVoucher.toLocaleString('id-ID'));
            $("#free_mouse").text("- IDR " + freeMouse.toLocaleString('id-ID'));

            hitungTotal();
        }
    });

});

});
</script>
<?= $this->endSection() ?>