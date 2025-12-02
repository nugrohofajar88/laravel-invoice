@extends('layouts/app')

@section('content')
<style type="text/css">
    .no{
        width: 4%;
    }
    .tanggal{
        vertical-align: middle;
        width: 10%; 
    }
    .no_invoice{
        vertical-align: middle;
        width: 10%; 
    } 
    .nama_customer{
        vertical-align: middle;
        width: 40%; 
    } 
    .nama_customer_panjang{
        vertical-align: middle;
        width: 50%; 
    } 
    .jumlah{
        vertical-align: middle;
        width: 10%; 
    } 
    .status{
        vertical-align: middle;
        width: 10%; 
    } 
    .tools{
        width: 10%;
    }   

  /* Modal tambah item */
    .custom-height-modal {
        height: 80vh;
        max-height: 80vh;
    }

    .custom-height-modal .modal-content {
        height: 100%;
    }

    .custom-height-modal .modal-body {
        overflow-y: auto;
        flex: 1 1 auto; /* penting agar bisa expand dan scroll */
    }

    /* Set lebar kolom modal-add-item persis sesuai persentase */
    #list_product {
        table-layout: fixed;   /* paksa tabel ikuti width yg ada di <th> */
        width: 100% !important;
    }

    #list_product th, 
    #list_product td {
        word-wrap: break-word; /* biar teks panjangnya turun baris */
    }

    #modal-loading {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1055; /* di atas modal backdrop */
        background: rgba(255, 255, 255, 0.8); /* opsional */
        padding: 20px 40px;
        border-radius: 10px;
        backdrop-filter: blur(3px); /* opsional */
    }

</style>

<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">{{ $title }}</h1>    

<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Invoice</h6>
    </div>
    <div class="card-body">
        <div class="row" style="display:@if (!is_admin() && !is_center_admin())none;@else block; @endif">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-12 pull-left">
                        <input type="hidden" id="default_id_office" value="{{ auth()->user()->id_office }}">
                        <div class="row">
                        <div class="col-md-8">
                            <div style="margin-bottom:5px;">
                            <select placeholder="Kantor Cabang" class="form-control" name="head_id_office" id="head_id_office" style="width: 50%;">
                            </select>
                            </div>    
                        </div>
                        <div class="col-md-4"></div>
                        </div>
                        <div class="row">
                        <div class="col-md-8">
                            <div style="margin-bottom:5px;">  
                            <select placeholder="Nama Customer" class="form-control" name="head_id_customer" id="head_id_customer" style="width: 50%;">
                            </select>
                            </div>
                        </div>
                        <div class="col-md-4"></div>
                        </div>
                    </div>
                </div>
            </div>
            <br>
        </div>
        <div class="table-responsive">
            <input type="hidden" name="invoice_type" id="invoice_type" value="{{ $invoice_type }}">
            <input type="hidden" name="id_office" id="id_office" value="">
            <input type="hidden" name="id_customer" id="id_customer" value="">
            <table class="table table-bordered table-sm" id="list_data" width="100%" cellspacing="0">
                @if ($invoice_type == '')
                    <thead class="bg-primary text-white">
                        <tr class="text-center">
                            <th class="no no-sort">No</th>
                            <th class="tanggal">Tanggal</th>
                            <th class="no_invoice">No. Invoice</th>
                            <th class="nama_customer">Nama Customer</th>
                            <th class="jumlah">Jumlah</th>
                            <th class="status">Status</th>
                            <th class="tools"></th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>No. Invoice</th>
                            <th>Nama Customer</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </tfoot>
                @else
                    <thead class="bg-primary text-white">
                        <tr class="text-center">
                            <th class="no no-sort">No</th>
                            <th class="tanggal">Tanggal</th>
                            <th class="no_invoice">No. Invoice</th>
                            <th class="nama_customer_panjang">Nama Customer</th>
                            <th class="jumlah">Jumlah</th>
                            <th class="tools"></th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>No. Invoice</th>
                            <th>Nama Customer</th>
                            <th>Jumlah</th>
                            <th></th>
                        </tr>
                    </tfoot>
                @endif
                
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable custom-height-modal">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Detil Invoice</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div>
            <form id="invoice-detail">
                <div class="form-group row text-sm-right text-left">
                    <label for="invoice_number" class="col-sm-2 col-form-label font-weight-bold">No. Invoice :</label>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" id="invoice_number" disabled>
                    </div>
                    <label for="machine" class="col-sm-2 col-form-label font-weight-bold">Mesin :</label>
                    <div class="col-sm-4 machine">
                        
                    </div>
                </div>
                <div class="form-group row text-sm-right text-left">
                    <label for="transacted_on" class="col-sm-2 col-form-label font-weight-bold">Tgl. Transaksi :</label>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" id="transacted_on" disabled>
                    </div>
                    <label for="operator" class="col-sm-2 col-form-label font-weight-bold">Nama Petugas :</label>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" id="operator" disabled>
                    </div>
                </div>
                <div class="form-group row text-sm-right text-left">
                    <label for="customer" class="col-sm-2 col-form-label font-weight-bold">Nama Customer :</label>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" id="customer" disabled>
                    </div>
                </div>
            </form>

            <form autocomplete="off" name="frmFile" id="frmFile">
                @csrf
                <table id="list_product" class="table table-bordered" style="width:100%">
                <thead class="bg-primary text-white">
                    <tr>
                        <th class="text-center" style="width: 5%;"></th>
                        <th class="text-center" style="width: 45%;">Nama Produk</th>
                        <th class="text-center" style="width: 15%;">Harga</th>
                        <th class="text-center" style="width: 10%;">Qty</th>                        
                        <th class="text-center" style="width: 10%;">Disc. (%)</th>
                        <th class="text-center" style="width: 15%;">Jumlah</th>
                    </tr>
                </thead>
                </table>
            </form>
        </div>
      </div>
      <div class="modal-footer">
        <div class="row w-100 text-center" id="invoice-buttons"></div>
      </div>
    </div>
  </div>
</div>

{{-- Modal notif --}}
<div id="notification" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <p id="notif_msg"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light btn-sm" data-dismiss="modal">OK</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

{{-- Modal loading --}}
<div id="modal-loading" style="display:none;" class="text-center my-3">
    <div class="spinner-border text-secondary"></div>
    <div>Loading invoice...</div>
</div>



@endsection

@section('script_footer')
<script>
    $(document).ready(function() {

        if ($('#head_id_office').length > 0) {
			$.ajax({
				url: "{{ route('getOffices') }}", 
				type: "get",
				dataType: "json",
				data: {
				},
				success: function(result){

		  			$("#head_id_office").select2({
		  				data : result.data,
		  				theme: 'bootstrap4',
		  				placeholder: "--Pilih Kantor Cabang--",
		  			});

		  			var id_office = $("#default_id_office").val();

		  			if(id_office.length > 0){
		  				$('#head_id_office').val(id_office).trigger('change');
		  			}
				}
			});
		}

        $('#head_id_office').on('change', function (e) {
		  	var id_office = $("#head_id_office").find("option:selected").val();

            $("#id_office").val(id_office);
            
            $.ajax({
                url: "{{ route('getCustomers') }}", 
                type: "get",
                dataType: "json",
                data: {
                    id_office : id_office
                },
                success: function(result){
                    if ($('#head_id_customer').hasClass("select2-hidden-accessible")) {
                        // Select2 has been initialized
                        $("#head_id_customer").select2('destroy');
                    }
                    $("#head_id_customer").html("");
                    $("#head_id_customer").select2({
                        data : result.data,
                        theme: 'bootstrap4',
                        placeholder: "--Pilih Customer--",
                    });

                    table.ajax.reload();
                }
            });		
		});

        $('#head_id_customer').on('select2:select', function (e) {
		  	var data = e.params.data;

            $("#id_customer").val(data.id);
            table.ajax.reload();
		});

        let columns = [
            { data: "id_office", className: "text-center" },
            { data: "transacted_on", className: "text-center" },
            { data: "invoice_number", className: "text-center" },
            { data: "name_customer" },
            { data: "total", className: "text-right" }
        ];
        if($("#invoice_type").val() == ''){
            columns.push({ data: "status_label", className: "text-center" });
        }

        // Kolom action
        columns.push({
            data: "id_invoice",
            className: "text-center",
            createdCell: function (td, cellData, rowData) {
                $(td).html(rowData.tools);
            }
        });

        let table = $('#list_data').DataTable({
            ajax: {
                url: "{{ route('getInvoices') }}",
                data: function (d) {
                    d.id_office    = $("#id_office").val();
                    d.id_customer  = $("#id_customer").val();
                    d.invoice_type = $("#invoice_type").val();
                }
            },
            columns: columns,
            columnDefs: [
                { 
                    "orderable": false, 
                    "targets": 0, 
                    "searchable": false, 
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                 } // Disables sorting for columns with the class 'no-sort'
            ]
        });

        // reset form otomatis tiap modal ditutup
        $('#staticBackdrop').on('hidden.bs.modal', function () {
            
        });

        $(".custom-file-input").on("change", function() {
		  var fileName = $(this).val().split("\\").pop();
		  $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
		});

        $("#uploadfile").on("click", function(){
			var bar = $('#bar');
  			var percent = $('#percent');

  			var form = $('#frmFile')[0];
			var data = new FormData(form);	

			$('.msg').hide();
			$('.progress').show();

			$.ajax({
				xhr : function() {
					var xhr = new window.XMLHttpRequest();
					xhr.upload.addEventListener('progress', function(e){
						if(e.lengthComputable){
							console.log('Bytes Loaded : ' + e.loaded);
							console.log('Total Size : ' + e.total);
							console.log('Persen : ' + (e.loaded / e.total));
							
							var percent = Math.round((e.loaded / e.total) * 100);
							
							$('#progressBar').attr('aria-valuenow', percent).css('width', percent + '%').text(percent + '%');
						}
					});
					return xhr;
				},
				
				type : 'POST',
				url : "invoices/upload_invoice_item_attachment",
				data : data,
				processData : false,
				contentType : false,
				success : function(response){
					$('form')[0].reset();
					$('.progress').hide();
					$('.msg').show();
					if(response == ""){
						$('.msg').html('File gagal di upload!');
					}else{
						var msg = response;
						$('.msg').html(msg+". <span style='color:#fff;'>Halaman akan direfresh dalam <span id='timeleft'>5</span> detik.</span>");

						var countDownDate = new Date().getTime()+6000;
						var x = setInterval(function() {
							var now = new Date().getTime();
							var distance = countDownDate - now;
							var seconds = Math.floor((distance % (1000 * 60)) / 1000);

							document.getElementById("timeleft").innerHTML = seconds;

							// If the count down is finished, write some text
							if (seconds < 1) {
								clearInterval(x);
								history.go(0);
							}
						}, 1000);

					}
				}
			});
		});
    });

    function invoiceTodo(elm, id_invoice, category = ""){
    	var option = $(elm).find("option:selected").val();
        if(option != "--Pilih--"){
            var id_office = $(elm).data("id_office");
    	    var id_customer = $(elm).data("id_customer");

            $.ajax({
                url: "{{ route('getInvoiceDetail') }}", 
                type: "get",
                dataType: "json",
                data: {
                    id_invoice : id_invoice,
                    id_office : id_office,
                    id_customer : id_customer,
                    cat : category
                },
                beforeSend: function() {
                    $("#modal-loading").show();
                },
                complete: function() {
                    $("#modal-loading").hide();
                },
                success: function(result){
                    if(result.message == "success"){
                        let category = result.data.category;
                        let customer = result.data.customer;
                        let invoice = result.data.invoices;
                        let post_max_size = result.data.post_max_size;
                        let upload_max = result.data.upload_max;
                        let user = result.data.user;

                        $("#customer").val(customer.name);
                        $("#invoice_number").val(invoice.invoice_number);
                        $("#transacted_on").val(invoice.transacted_on);
                        $("#operator").val(invoice.name_operator);
                        $(".machine").html(invoice.machines);

                        // Loop items
                        let itemsHtml = "";
                        let i = 1;
                        $.each(invoice.items, function(id, item){
                            itemsHtml += `
                                <tr>
                                    <td class="text-center">${i}</td>
                                    <td>${item.description}</td>
                                    <td class="text-right">${Number(item.price).toLocaleString()}</td>
                                    <td class="text-center">${item.qty}</td>
                                    <td class="text-center">${Number(item.discount).toLocaleString()}</td>
                                    <td class="text-right">${Number(item.due).toLocaleString()}</td>
                                </tr>
                            `;

                            // render files table
                            let filesHtml = "";
                            if (item.files && item.files.length > 0) {
                                filesHtml += `<table style="margin-top:5px; width: 100%;" class="table table-condensed table-sm">`;
                                $.each(item.files, function(idx, file){
                                    // preview image kalau memang gambar
                                    let view = "";
                                    if (/\.(jpg|jpeg|png|gif)$/i.test(file.encrypted_name)) {
                                        view = `
                                            <div class="col-sm-1">
                                                <a href="${file.location}/${file.encrypted_name}" 
                                                data-toggle="lightbox" 
                                                data-title="${file.original_name}" 
                                                data-gallery="gallery">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>`;
                                    }

                                    let download = `<a target="_self" href="invoices/get_file/${file.id}" class="btn-sm btn-success"><i class="fas fa-download"></i></a>`;
                                    let del = `<a target="_self" onclick="remove(this,${file.id})" class="btn-sm btn-danger btn-flat"><i class="fa fa-trash"></i></a>`;

                                    filesHtml += `
                                        <tr>
                                            <td style="width:85%;">${file.original_name}</td>
                                            <td style="width:5%; text-align:center;">${view}</td>
                                            <td style="width:5%; text-align:center;">${download}</td>
                                            <td style="width:5%; text-align:center;">${del}</td>
                                        </tr>
                                    `;
                                });
                                filesHtml += `</table>`;
                            }

                            // tombol add file + container
                            itemsHtml += `
                                <tr>
                                    <td></td>
                                    <td colspan="5">
                                        <div class="row">
                                            <div class="col-md-2">
                                                <button type="button" class="btn btn-block btn-success btn-sm" onclick="addFile(${id})">
                                                    <i class="fas fa-plus"></i> Add File
                                                </button>
                                            </div>
                                            <div class="col-md-3">
                                                <small>(Max file size: ${result.data.upload_max})</small>
                                            </div>
                                        </div>
                                        ${filesHtml}
                                        <div class="file_container_${id}"></div>
                                    </td>
                                </tr>
                            `;
                            
                            i++;
                        });
                        // Tambahkan subtotal, diskon, total
                        itemsHtml += `
                        <tr>
                            <td colspan="5" class="text-right">Subtotal</td>
                            <td class="text-right">${Number(invoice.invoice_amount).toLocaleString()}</td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-right">Disc. (${invoice.invoice_discount}%)</td>
                            <td class="text-right">${Number(invoice.invoice_discount_amount).toLocaleString()}</td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-right"><strong>Total</strong></td>
                            <td class="text-right"><strong>${Number(invoice.invoice_due).toLocaleString()}</strong></td>
                        </tr>
                        `;


                        // reset isi table & masukkan baris baru
                        $("#list_product").find("tbody").remove(); 
                        $("#list_product").append("<tbody>"+itemsHtml+"</tbody>");

                        // render tombol
                        let enc = {
                            office: invoice.id_office,
                            customer: invoice.id_customer,
                            invoice: invoice.id_invoice
                        };
                        $("#invoice-buttons").html(buildInvoiceButtons(invoice, category, user, enc, result.data.upload_max));

                    }

                    $('#staticBackdrop').modal('show');
                }
            });		
        }    
    }  

    function deleteSales(id) {
        Swal.fire({
            title: 'Hapus Data',
            text: "Apakah Anda yakin ingin menghapus data ini?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('salesDestroy', ':id') }}".replace(':id', id),
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        Swal.fire(
                            'Deleted!',
                            'Data telah dihapus.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.fire(
                            'Error!',
                            'Gagal menghapus data.',
                            'error'
                        );
                    }
                });
            }
        });
    }

    function addFile(id_invoice_item){
		var html = ''+
		'<div class="input-group row_file" style="margin: 5px 0;">'+
        '	<div class="custom-file">'+
        '   	<input type="file" class="custom-file-input" name="files[]['+id_invoice_item+']" onchange="showFileName(this)">'+
        '       <label class="custom-file-label" for="custmFile">Choose file</label>'+
        '   </div>'+
        '   <div class="input-group-append">'+
        '   	<button class="btn btn-warning" type="button" onclick="removeFile(this)"><i class="fas fa-times-circle"></i> <span>Cancel</span></button>'+
        '  </div>'+
        '</div>';

        $(".file_container_"+id_invoice_item).append(html);
	}

	function removeFile(elm){
		var row = $(elm).closest("div.row_file");
		$(row).remove();
	}

	function showFileName(elm){
		var fileName = $(elm).val().split("\\").pop();
		$(elm).siblings(".custom-file-label").addClass("selected").html(fileName);
	}

	function remove(elm, id_file) {
		$.ajax({
			url: "invoices/remove_file", 
			type: "post",
			dataType: "json",
			data: {
				id_file : id_file
			},
			success: function(data){
				if(data.result == 1)	{
					$(elm).closest("tr").remove();
				}
			}
		});
	}

    function buildInvoiceButtons(invoice, category, user, enc, upload_max) {
        let disabled_upload_file = user.is_operator ? "" : "disabled";
        let disabled_request_token = "disabled";
        let disabled_generate_token = "disabled";

        if (invoice.status < 3 && invoice.machines && !user.is_customer_services && !user.is_operator) {
            disabled_request_token = "";
        }

        if ((invoice.status >= 1 && invoice.status <= 3) &&
            !user.is_branch_admin &&
            !user.is_customer_services &&
            !user.is_operator) {
            disabled_generate_token = "";
        }

        let html = "";

        switch (category) {
            case "confirm":
                html = `
                    <div class="col-md-2"></div>
                    <div class="col-md-2">
                    <button type="button" class="btn btn-block btn-light btn-sm" data-dismiss="modal">
                        <i class="fas fa-step-backward"></i> Close
                    </button>
                    </div>
                    <div class="col-md-2">
                    <button type="button" class="btn btn-block btn-warning btn-sm" id="uploadfile" ${disabled_upload_file}>
                        <i class="fas fa-upload"></i> Upload File
                    </button>
                    </div>
                    <div class="col-md-2">
                    <button type="button" class="btn btn-block btn-primary btn-sm" id="requesttoken" ${disabled_request_token}>
                        <i class="fas fa-key"></i> Request Token
                    </button>
                    </div>
                    <div class="col-md-2">
                    <button type="button" class="btn btn-block btn-danger btn-sm" id="print"
                        onclick="window.location.href='invoices/go_print?id_office=${enc.office}&id_customer=${enc.customer}&id_invoice=${enc.invoice}&print=0'">
                        <i class="fas fa-print"></i> Print
                    </button>
                    </div>
                    <div class="col-md-2"></div>
                `;
                break;

            case "requesttoken":
                html = `
                    <div class="col-md-3"></div>
                    <div class="col-md-2">
                    <button type="button" class="btn btn-block btn-light btn-sm" data-dismiss="modal">
                        <i class="fas fa-step-backward"></i> Close
                    </button>
                    </div>
                    <div class="col-md-2">
                    <button type="button" class="btn btn-block btn-info btn-sm" id="generatetoken" ${disabled_generate_token}>
                        <i class="fas fa-history"></i> Generate Token
                    </button>
                    </div>
                    <div class="col-md-2">
                    <button type="button" class="btn btn-block btn-danger btn-sm" id="print"
                        onclick="window.location.href='invoices/go_print?id_office=${enc.office}&id_customer=${enc.customer}&id_invoice=${enc.invoice}&print=0'">
                        <i class="fas fa-print"></i> Print
                    </button>
                    </div>
                    <div class="col-md-3"></div>
                `;
                break;

            case "done":
            case "cancel":
                html = `
                    <div class="col-md-4"></div>
                    <div class="col-md-2">
                    <button type="button" class="btn btn-block btn-light btn-sm" data-dismiss="modal">
                        <i class="fas fa-step-backward"></i> Close
                    </button>
                    </div>
                    <div class="col-md-2">
                    <button type="button" class="btn btn-block btn-danger btn-sm" id="print"
                        onclick="window.location.href='invoices/go_print?id_office=${enc.office}&id_customer=${enc.customer}&id_invoice=${enc.invoice}&print=0'">
                        <i class="fas fa-print"></i> Print
                    </button>
                    </div>
                    <div class="col-md-4"></div>
                `;
                break;

            case "waitinglist":
                html = `
                    <div class="col-md-3"></div>
                    <div class="col-md-2">
                    <button type="button" class="btn btn-block btn-light btn-sm" data-dismiss="modal">
                        <i class="fas fa-step-backward"></i> Close
                    </button>
                    </div>
                    <div class="col-md-2">
                    <button type="button" class="btn btn-block btn-primary btn-sm" id="run_process"
                        data-id_office="${enc.office}" data-id_customer="${enc.customer}" data-id_invoice="${enc.invoice}">
                        <i class="fas fa-cogs"></i> Process
                    </button>
                    </div>
                    <div class="col-md-2">
                    <button type="button" class="btn btn-block btn-danger btn-sm" id="print"
                        onclick="window.location.href='invoices/go_work?id_office=${enc.office}&id_customer=${enc.customer}&id_invoice=${enc.invoice}&print=0'">
                        <i class="fas fa-print"></i> Cetak Perintah Kerja
                    </button>
                    </div>
                    <div class="col-md-3"></div>
                `;
                break;

            case "processing":
                html = `
                    <div class="col-md-1"></div>
                    <div class="col-md-2">
                    <button type="button" class="btn btn-block btn-light btn-sm" data-dismiss="modal">
                        <i class="fas fa-step-backward"></i> Close
                    </button>
                    </div>
                    <div class="col-md-2">
                    <button type="button" class="btn btn-block btn-primary btn-sm" id="run_process"
                        data-id_office="${enc.office}" data-id_customer="${enc.customer}" data-id_invoice="${enc.invoice}">
                        <i class="fas fa-download"></i> Download Files
                    </button>
                    </div>
                    <div class="col-md-2">
                    <button type="button" class="btn btn-block btn-info btn-sm" id="generatetoken" ${disabled_generate_token}>
                        <i class="fas fa-history"></i> Generate Token
                    </button>
                    </div>
                    <div class="col-md-2">
                    <button type="button" class="btn btn-block btn-success btn-sm" id="endprocess">
                        <i class="fas fa-check"></i> Selesai
                    </button>
                    </div>
                    <div class="col-md-2">
                    <button type="button" class="btn btn-block btn-danger btn-sm" id="print"
                        onclick="window.location.href='invoices/go_print?id_office=${enc.office}&id_customer=${enc.customer}&id_invoice=${enc.invoice}&print=0'">
                        <i class="fas fa-print"></i> Print
                    </button>
                    </div>
                    <div class="col-md-1"></div>
                `;
                break;
        }

        return html;
    }

</script>

    @session('success')
        <script>
            Swal.fire({
                title: "Sukses",
                text: "{{ session('success') }}",
                icon: "success"
            });
        </script>
    @endsession

    @session('error')
        <script>
            Swal.fire({
                title: "Gagal",
                text: "{{ session('error') }}",
                icon: "error"
            });
        </script>
    @endsession
@endsection