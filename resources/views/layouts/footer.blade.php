<!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2020</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('sbadmin2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('sbadmin2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('sbadmin2/js/sb-admin-2.min.js') }}"></script>
    <!-- Page level plugins -->
    <script src="{{ asset('sbadmin2/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

    <!-- Page level custom scripts -->
    <script src="{{ asset('sbadmin2/js/demo/datatables-demo.js') }}"></script>

    <script src="{{ asset('sweetalert2/dist/sweetalert2.all.min.js') }}"></script>

    <script src="{{ asset('jquery-mask/jquery.mask.min.js') }}"></script>

    <script src="{{ asset('sbadmin2/vendor/select2/js/select2.full.min.js') }}"></script>

    @vite(['resources/js/app.js'])

    <script>
        calculateInvoice = function() {
            $.ajax({
                url: "{{ route('calculateInvoices') }}", 
                type: "get",
                dataType: "json",
                success: function(result){
                    let row = result.data;
                    $("#total-invoice-confirm").html(row.status_0);
                    $("#total-invoice-requesttoken").html(row.status_1);
                    $("#total-invoice-waitinglist").html(row.status_2);
                    $("#total-invoice-processing").html(row.status_3);
                }
            });     
        }

        calculateInvoice();
    </script>
</body>

</html>