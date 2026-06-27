<?php include("include/head.php");?>
  <body class="page-header-fixed">
    <div class="page-header navbar navbar-fixed-top">
      <!-- BEGIN HEADER INNER -->
      <?php include("include/header.php");?>
      <!-- END HEADER INNER -->
    </div>
    <div class="clearfix"></div>
    <div class="page-container">
      <!-- Start page sidebar wrapper -->
      <?php include("include/sidebar.php");?>
      <!-- End page sidebar wrapper -->
      <!-- Start page content wrapper -->
      <div class="page-content-wrapper animated fadeInRight">
        <div class="page-content">
          <div class="row wrapper border-bottom page-heading">
            <div class="col-lg-12">
              <h2>DataTables</h2>
              <ol class="breadcrumb">
                <li><a href="index.html">Home</a></li>
                <!-- <li><a>Tables</a></li> -->
                <li class="active"><strong>Add Wallet</strong></li>
              </ol>
            </div>
            <div class="col-lg-12"></div>
          </div>
          <div class="wrapper-content">
            
            <div class="row">
              <div class="col-lg-12 top20">
              <div class="widgets-container">
                <h5>Add Wallet Address</h5>
                <hr>
                <form >
                  <div class="row">
                    <div class="col-md-9">
                      <input class="form-control" placeholder="wallet address" type="text">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn blue">Add Wallet</button>
                    </div>
                    
                  </div>
                </form>
                
              </div>
            </div>
              <div class="col-lg-12">
                <div class="ibox float-e-margins">
                  <div class="ibox-title">
                    <!-- <h5>Buttons Extension Demos</h5> -->
                  </div>
                  <div class="ibox-content collapse in">
                    <div class="widgets-container">
                      <div>
                        <table
                          id="example7"
                          class="display nowrap table responsive nowrap table-bordered"
                        >
                          <thead>
                            <tr>
                              <th>ID</th>
                              <th>Wallet Address</th>
                              
                              <th>Action</th>
                            </tr>
                          </thead>
                          <!-- <tfoot>
                            <tr>
                              <th>Wallet Address</th>
                              
                              <th>Action</th>
                            </tr>
                          </tfoot> -->
                          <tbody>
                            <?php
                              $usersWallet=$crud->Read("users_wallet","1 order by `id` desc");
                              if ($usersWallet) {
                                $n=0;
                                foreach ($usersWallet as $wallet) 
                            { ?>
                            
                            <tr>
                              <td><?php echo ++$n; ?></td>
                              <td style="color: #74d5f2"><?php echo $wallet['wallet_address'] ;?></td>
                              <td><a
                                  href="javascript:;"
                                  class="btn btn-outline btn-sm purple"
                                >
                                  <i class="fa fa-edit"></i> Edit
                                </a>
                                <a
                                  href="javascript:;"
                                  class="btn btn-outline dark btn-sm black"
                                >
                                  <i class="fa fa-trash-o"></i> Delete
                                </a>
                                <a href="javascript:;" class="btn btn-outline btn-sm green"
   id="payButton_<?php echo $wallet['id']; ?>"
   data-wallet="<?php echo $wallet['wallet_address']; ?>"
   data-amount="100"  
   onclick="payCrypto('<?php echo $wallet['id']; ?>', '<?php echo $wallet['wallet_address']; ?>')">
   <i class="fa fa-edit"></i> Pay
</a>

                                  <i class="fa fa-edit"></i> Pay
                                </a>
                              </td>

                            </tr>
                            <?php }
                            }
                            ?>
                            
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- start footer -->
          <div class="footer">
            <div class="pull-right">
              <ul class="list-inline">
                <li><a title="" href="index.html">Dashboard</a></li>
                <li><a title="" href="mailbox.html"> Inbox </a></li>
                <li><a title="" href="blog.html">Blog</a></li>
                <li><a title="" href="contacts.html">Contacts</a></li>
              </ul>
            </div>
            <div><strong>Copyright</strong> AdminBag Company &copy; 2017</div>
          </div>
        </div>
      </div>
    </div>
    <!-- Go top -->
    <a href="#" class="scrollup"><i class="fa fa-chevron-up"></i></a>
    <!-- Go top -->
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="assets/js/vendor/jquery.min.js"></script>
    <!-- bootstrap js -->
    <script src="assets/js/vendor/bootstrap.min.js"></script>
    <script
      type="text/javascript"
      src="assets/js/vendor/jasny-bootstrap.min.js"
      charset="UTF-8"
    ></script>
    <!-- slimscroll js -->
    <script
      type="text/javascript"
      src="assets/js/vendor/jquery.slimscroll.js"
    ></script>
    <!-- dataTables-->
    <script
      type="text/javascript"
      src="assets/js/vendor/jquery.dataTables.js"
    ></script>
    <script
      type="text/javascript"
      src="assets/js/vendor/dataTables.bootstrap.min.js"
    ></script>
    <!-- js for print and download -->
    <script
      type="text/javascript"
      src="assets/js/vendor/dataTables.buttons.min.js"
    ></script>
    <script
      type="text/javascript"
      src="assets/js/vendor/buttons.flash.min.js"
    ></script>
    <script type="text/javascript" src="assets/js/vendor/jszip.min.js"></script>
    <script
      type="text/javascript"
      src="assets/js/vendor/pdfmake.min.js"
    ></script>
    <script type="text/javascript" src="assets/js/vendor/vfs_fonts.js"></script>
    <script
      type="text/javascript"
      src="assets/js/vendor/buttons.html5.min.js"
    ></script>
    <script
      type="text/javascript"
      src="assets/js/vendor/buttons.print.min.js"
    ></script>
    <script
      type="text/javascript"
      src="assets/js/vendor/dataTables.responsive.min.js"
    ></script>
    <script
      type="text/javascript"
      src="assets/js/vendor/dataTables.fixedHeader.min.js"
    ></script>
    <!-- pace js -->
    <script src="assets/js/vendor/pace/pace.min.js"></script>
    <!-- main js -->
    <script src="assets/js/main.js"></script>
    <script>
      var dataSet = [
        [
          "Jordan Belfort",
          "System Architect",
          "Edinburgh",
          "5421",
          "2011/04/25",
          "$320,800",
        ],
        [
          "Naomi Lapaglia",
          "Accountant",
          "Tokyo",
          "8422",
          "2011/07/25",
          "$170,750",
        ],
        [
          "Auckland Straight Line Host",
          "Junior Technical Author",
          "San Francisco",
          "1562",
          "2009/01/12",
          "$86,000",
        ],
        [
          "Donnie Azoff",
          "Senior Javascript Developer",
          "Edinburgh",
          "6224",
          "2012/03/29",
          "$433,060",
        ],
        ["Mark Hanna", "Accountant", "Tokyo", "5407", "2008/11/28", "$162,700"],
        [
          "Jean-Jacques Saurel",
          "Integration Specialist",
          "New York",
          "4804",
          "2012/12/02",
          "$372,000",
        ],
        [
          "Patrick Denham",
          "Sales Assistant",
          "San Francisco",
          "9608",
          "2012/08/06",
          "$137,500",
        ],
        [
          "Teresa Petrillo",
          "Integration Specialist",
          "Tokyo",
          "6200",
          "2010/10/14",
          "$327,900",
        ],
        [
          "Brad",
          "Javascript Developer",
          "San Francisco",
          "2360",
          "2009/09/15",
          "$205,500",
        ],
        [
          "Max Belfort",
          "Software Engineer",
          "Edinburgh",
          "1667",
          "2008/12/13",
          "$103,600",
        ],
        [
          "Manny Riskin",
          "Office Manager",
          "London",
          "3814",
          "2008/12/19",
          "$90,560",
        ],
        [
          "Aunt Emma",
          "Support Lead",
          "Edinburgh",
          "9497",
          "2013/03/03",
          "$342,000",
        ],
        [
          "Chantalle",
          "Regional Director",
          "San Francisco",
          "6741",
          "2008/10/16",
          "$470,600",
        ],
        [
          "Nicky 'Rugrat' Koskoff",
          "Senior Marketing Designer",
          "London",
          "3597",
          "2012/12/18",
          "$313,500",
        ],
        [
          "Captain Ted Beecham",
          "Regional Director",
          "London",
          "1965",
          "2010/03/17",
          "$385,750",
        ],
        [
          "Leah Belfort",
          "Marketing Designer",
          "London",
          "1581",
          "2012/11/27",
          "$198,500",
        ],
        [
          "Toby Welch",
          "Chief Financial Officer (CFO)",
          "New York",
          "3059",
          "2010/06/09",
          "$725,000",
        ],
        [
          "Chester Ming",
          "Systems Administrator",
          "New York",
          "1721",
          "2009/04/10",
          "$237,500",
        ],
        [
          "Alden 'Sea Otter' Kupferberg",
          "Software Engineer",
          "London",
          "2558",
          "2012/10/13",
          "$132,000",
        ],
        [
          "Janet",
          "Personnel Lead",
          "Edinburgh",
          "2290",
          "2012/09/26",
          "$217,500",
        ],
        [
          "Robbie ",
          "Development Lead",
          "New York",
          "1937",
          "2011/09/03",
          "$345,000",
        ],
        [
          "Steve Madden",
          "Chief Marketing Officer (CMO)",
          "New York",
          "6154",
          "2009/06/25",
          "$675,000",
        ],
        [
          "Kimmie Belzer",
          "Pre-Sales Support",
          "New York",
          "8330",
          "2011/12/12",
          "$106,450",
        ],
        [
          "Hildy Azoff",
          "Sales Assistant",
          "Sidney",
          "3023",
          "2010/09/20",
          "$85,600",
        ],
        [
          "Lucas Solomon",
          "Chief Executive Officer (CEO)",
          "London",
          "5797",
          "2009/10/09",
          "$1,200,000",
        ],
        [
          "Honorary Samantha Stogel",
          "Developer",
          "Edinburgh",
          "8822",
          "2010/12/22",
          "$92,575",
        ],
        [
          "Nolan Drager",
          "Regional Director",
          "Singapore",
          "9239",
          "2010/11/14",
          "$357,650",
        ],
        [
          "Jenette Caldwell",
          "Software Engineer",
          "San Francisco",
          "1314",
          "2011/06/07",
          "$206,850",
        ],
        [
          "Jennifer Acosta",
          "Chief Operating Officer (COO)",
          "San Francisco",
          "2947",
          "2010/03/11",
          "$850,000",
        ],
        [
          "Jennifer Chang",
          "Regional Marketing",
          "Tokyo",
          "8899",
          "2011/08/14",
          "$163,000",
        ],
        [
          "Jessica E. Summerville",
          "Integration Specialist",
          "Sidney",
          "2769",
          "2011/06/02",
          "$95,400",
        ],
        [
          "Jonas Alexander",
          "Developer",
          "London",
          "6832",
          "2009/10/22",
          "$114,500",
        ],
        [
          "Lael Greer",
          "Technical Author",
          "London",
          "3606",
          "2011/05/07",
          "$145,000",
        ],
        [
          "Martena Mccray",
          "Team Leader",
          "San Francisco",
          "2860",
          "2008/10/26",
          "$235,500",
        ],
        [
          "Michael Bruce",
          "Post-Sales support",
          "Edinburgh",
          "8240",
          "2011/03/09",
          "$324,050",
        ],
        [
          "Michael Silva",
          "Marketing Designer",
          "San Francisco",
          "5384",
          "2009/12/09",
          "$85,675",
        ],
      ];
      $(document).ready(function () {
        // Flexible table

        $("#example").DataTable();

        // Scroll Horizontal example

        var table = $("#example2").DataTable({
          responsive: true,
          paging: false,
          fixedHeader: {
            headerOffset: 40,
          },
        });

        // Check Click row

        var table = $("#example3").DataTable();
        $("#example3 tbody").on("click", "tr", function () {
          var data = table.row(this).data();
          alert("You clicked on " + data[0] + "'s row");
        });

        // Javascript sourced data table

        $("#example4").DataTable({
          data: dataSet,
          columns: [
            {
              title: "Name",
            },
            {
              title: "Position",
            },
            {
              title: "Office",
            },
            {
              title: "Extn.",
            },
            {
              title: "Start date",
            },
            {
              title: "Salary",
            },
          ],
        });

        //addRow
        var t = $("#example5").DataTable();
        var counter = 1;

        $("#addRow").on("click", function () {
          t.row
            .add([
              counter + ".1",
              counter + ".2",
              counter + ".3",
              counter + ".4",
              counter + ".5",
            ])
            .draw(false);

          counter++;
        });

        // Individual column searching

        // Setup - add a text input to each footer cell
        $("#example6 tfoot th").each(function () {
          var title = $(this).text();
          $(this).html(
            '<input class="form-control dataSearch" type="text" placeholder="Search ' +
              title +
              '" />'
          );
        });

        // DataTable
        var table = $("#example6").DataTable();

        // Apply the search
        table.columns().every(function () {
          var that = this;

          $("input", this.footer()).on("keyup change", function () {
            if (that.search() !== this.value) {
              that.search(this.value).draw();
            }
          });
        });

        // Advanced
        $("#example7").DataTable({
          dom: "Bfrtip",
          buttons: [
            {
              text: "copy",
              extend: "copy",
              className: "btn dark btn-outline",
            },
            {
              text: "csv",
              extend: "csv",
              className: "btn aqua btn-outline",
            },
            {
              text: "excel",
              extend: "excel",
              className: "btn aqua btn-outline",
            },
            {
              text: "pdf",
              extend: "pdf",
              className: "btn yellow  btn-outline",
            },
            {
              text: "print",
              extend: "print",
              className: "btn purple  btn-outline",
            },
          ],
        });
      });
    </script>
    <script type="text/javascript">
      function payCrypto(walletId, walletAddress) {
    // Amount of cryptocurrency to send
    var amount = $('#payButton_' + walletId).data('amount');  // Get the amount from the button data attribute
    
    // Create the FormData object to send additional data (if needed)
    var formData = new FormData();
    formData.append("walletAddress", walletAddress);
    formData.append("amount", amount);
    formData.append("cryptoCurrency", "btc");  // You can dynamically set this based on user's choice (e.g., BTC, ETH)
    
    // Now send the request to the backend for processing the payment
    $.ajax({
        type: "POST",
        processData: false,
        contentType: false,
        cache: false,
        dataType: "json",
        url: "xhr/pay-crypto",  // PHP script for handling payment (replace this URL as needed)
        mimeType: 'multipart/form-data',
        data: formData,
        success: function(response) {
            if (response.invoice_url) {
                // If the invoice URL is returned, show it to the user
                Swal.fire({
                    title: "Payment Invoice Created!",
                    text: "Click here to complete your payment.",
                    icon: "success",
                    confirmButtonText: 'Go to Invoice',
                    onClose: function() {
                        window.location.href = response.invoice_url;  // Redirect the user to the payment invoice URL
                    }
                });
            } else if (response.errorMessage) {
                // If there is an error message
                Swal.fire({
                    title: "Error!",
                    text: response.errorMessage,
                    icon: "error"
                });
            }
        },
        error: function(error) {
            Swal.fire({
                title: "Error!",
                text: "Something went wrong!",
                icon: "error"
            });
        }
    });
}

    </script>
  </body>
</html>
