<?php
include("include/head.php");
?>
  <body class="page-header-fixed">
    <div class="page-header navbar navbar-fixed-top">
      <!-- BEGIN HEADER INNER -->
      <?php
        include("include/header.php");
      ?>
      <!-- END HEADER INNER -->
    </div>
    <div class="clearfix"></div>
    <div class="page-container">
      <!-- Start page sidebar wrapper -->
      <?php
        include("include/sidebar.php");
      ?>
      <!-- End page sidebar wrapper -->
      <!-- Start page content wrapper -->
      <div class="page-content-wrapper animated fadeInRight">
        <div class="page-content">
          <div class="row border-bottom dashboard-header">
            <div class="col-sm-3">
              <div class="contact-box center-version">
                <a href="profile.html">
                  <img
                    src="assets/images/teem/a10.jpg"
                    class="img-circle"
                    alt="image"
                  />
                  <h3 class="m-b-xs"><strong>Susan Wenscombe</strong></h3>
                  <div class="font-bold">Graphics designer</div>
                  <address>
                    <strong>AdminBag, Inc.</strong><br />
                    Year of experience <strong>6</strong><br />
                    Projects open <strong>5</strong>
                  </address>
                </a>
                <div class="contact-box-footer">
                  <div class="m-t-xs btn-group">
                    <a class="btn btn-xs aqua"
                      ><i class="fa fa-phone"></i> Call
                    </a>
                    <a class="btn btn-xs aqua"
                      ><i class="fa fa-envelope"></i> Email</a
                    >
                    <a class="btn btn-xs aqua"
                      ><i class="fa fa-user-plus"></i> Follow</a
                    >
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-9">
              <div id="chartdiv1"></div>
            </div>
          </div>
          <!-- stat timeline and feed  -->
          <div class="top20">
            <!-- start calendar box -->
            <div class="col-lg-8">
              <div class="ibox float-e-margins">
                <div class="ibox-title">
                  <h5>Striped Table</h5>
                  <div class="ibox-tools">
                    <a
                      data-target="#demo18"
                      data-toggle="collapse"
                      class="collapse-link"
                    >
                      <i class="fa fa-chevron-up"></i>
                      <i class="fa fa-chevron-down"></i>
                    </a>
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                      <i class="fa fa-wrench"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-user">
                      <li><a href="#">Config option 1</a></li>
                      <li><a href="#">Config option 2</a></li>
                    </ul>
                    <a class="close-link"> <i class="fa fa-times"></i> </a>
                  </div>
                </div>
                <div id="demo18" class="ibox-content collapse in">
                  <div class="demo-container">
                    <div class="widgets-container">
                      <p>Drag a event and drop into callendar.</p>

                      <!-- Drag a event list-->
                      <div id="external-events">
                        <div class="row">
                          <div class="col-lg-3">
                            <div class="fc-event">My Event 1</div>
                          </div>
                          <div class="col-lg-3">
                            <div class="fc-event">My Event 2</div>
                          </div>
                          <div class="col-lg-3">
                            <div class="fc-event">My Event 3</div>
                          </div>
                          <div class="col-lg-3">
                            <div class="fc-event">My Event 4</div>
                          </div>
                        </div>
                        <p>
                          <input type="checkbox" id="drop-remove" />
                          <label for="drop-remove">Remove After Drop</label>
                        </p>
                      </div>
                    </div>
                  </div>
                  <div class="demo-container">
                    <div class="widgets-container">
                      <!-- Full Calendar -->
                      <div id="calendar"></div>
                      <div style="clear: both"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- End calendar box -->
            <div class="col-lg-4">
              <div class="social-feed-box">
                <div class="pull-right social-action dropdown">
                  <button class="dropdown-toggle aqua" data-toggle="dropdown">
                    <i class="fa fa-angle-down"></i>
                  </button>
                  <ul class="dropdown-menu m-t-xs">
                    <li><a href="#">Mute</a></li>
                    <li><a href="#">Block</a></li>
                    <li><a href="#">Report</a></li>
                  </ul>
                </div>
                <div class="social-avatar">
                  <a class="pull-left" href="#">
                    <img src="assets/images/teem/a9.jpg" alt="image" />
                  </a>
                  <div class="media-body">
                    <a href="#">Mitch Buchannon </a>
                    <small class="text-muted"
                      >Today 9:00 pm - 11.06.20117</small
                    >
                  </div>
                </div>
                <div class="social-body">
                  <img
                    alt=""
                    class="img-responsive"
                    src="assets/images/gallery/1.jpg"
                  />
                  <div class="btn-group">
                    <button class="btn aqua btn-xs">
                      <i class="fa fa-thumbs-up"></i> Like this!
                    </button>
                    <button class="btn aqua btn-xs">
                      <i class="fa fa-comments"></i> Comment
                    </button>
                    <button class="btn aqua btn-xs">
                      <i class="fa fa-share"></i> Share
                    </button>
                  </div>
                </div>
                <div class="social-footer">
                  <div class="social-comment">
                    <a class="pull-left" href="#">
                      <img src="assets/images/teem/a1.jpg" alt="image" />
                    </a>
                    <div class="media-body">
                      <a href="#">Mitch Buchannon </a> Lorem ipsum dolor sit
                      amet, consectetur adipiscing elit. Etiam euismod eleifend
                      ipsum, at posuere augue. Pellentesque mi felis, aliquam at
                      iaculis eu, mi felis, aliquam at iaculis mi felis, aliquam
                      at iaculis finibus eu ex. Integer efficitur tincidunt
                      malesuada. Sed sit amet molestie elit, vel placerat ipsum.
                      <br />
                      <a class="small" href="#"
                        ><i class="fa fa-thumbs-up"></i> 26 Like this!</a
                      >
                      - <small class="text-muted">12.06.2014</small>
                    </div>
                  </div>
                  <div class="social-comment">
                    <a class="pull-left" href="#">
                      <img src="assets/images/teem/a2.jpg" alt="image" />
                    </a>
                    <div class="media-body">
                      <a href="#">Robert Angier </a> Lorem ipsum dolor sit amet,
                      consectetur adipiscing elit. Etiam euismod eleifend ipsum,
                      at posuere augue. <br />
                      <a class="small" href="#"
                        ><i class="fa fa-thumbs-up"></i> 11 Like this!</a
                      >
                      - <small class="text-muted">2.01.2017</small>
                    </div>
                  </div>
                  <div class="social-comment">
                    <a class="pull-left" href="#">
                      <img src="assets/images/teem/a1.jpg" alt="image" />
                    </a>
                    <div class="media-body">
                      <a href="#"> Jordan Belfort </a> Lorem ipsum dolor sit
                      amet, consectetur adipiscing elit. Etiam euismod eleifend
                      ipsum, at posuere augue. <br />
                      <a class="small" href="#"
                        ><i class="fa fa-thumbs-up"></i> 11 Like this!</a
                      >
                      - <small class="text-muted">2.01.2017</small>
                    </div>
                  </div>
                  <div class="social-comment">
                    <a class="pull-left" href="#">
                      <img src="assets/images/teem/a10.jpg" alt="image" />
                    </a>
                    <div class="media-body">
                      <textarea
                        placeholder="Write comment..."
                        class="form-control"
                      ></textarea>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- End timeline and feed  -->
            <!-- projects list -->
            <div class="clearfix"></div>
            <div class="col-lg-12 bottom35">
              <div class="ibox float-e-margins">
                <div class="ibox-title">
                  <h5>All projects assigned to this account</h5>
                  <div class="ibox-tools">
                    <a class="btn aqua btn-xs" href="#">Create new project</a>
                  </div>
                </div>
                <div class="ibox-content collapse in" id="demo1">
                  <div class="widgets-container">
                    <div class="row m-b-sm m-t-sm">
                      <div class="col-md-1">
                        <button
                          class="red btn btn-outline btn-sm"
                          id="loading-example-btn"
                          type="button"
                        >
                          <i class="fa fa-refresh"></i> Refresh
                        </button>
                      </div>
                      <div class="col-md-11">
                        <div class="input-group">
                          <input
                            id="search-projects"
                            type="text"
                            class="input-sm form-control"
                            placeholder="Search"
                          />
                          <span class="input-group-btn">
                            <button class="btn btn-sm aqua" type="button">
                              Go!
                            </button>
                          </span>
                        </div>
                      </div>
                    </div>
                    <!-- All projects assigned to this account -->
                    <div class="project-list">
                      <table
                        id="proList"
                        class="table table-hover responsive nowrap table-bordered"
                      >
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Project Name</th>
                            <th>Start Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th class="project-actions">Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#"> Microsoft Corporation</a> <br />
                              <small>Created 10.09.2016</small>
                            </td>
                            <td>15/09/2019</td>
                            <td>30/09/2016</td>
                            <td class="project-completion">
                              <small>Completion with: 100%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 100%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#">Oracle Corporation</a> <br />
                              <small>Created 10.06.2015</small>
                            </td>
                            <td>10/06/2015</td>
                            <td>01/04/2016</td>
                            <td class="project-completion">
                              <small>Completion with: 30%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 30%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label label-default">Unactive</span>
                            </td>
                            <td class="project-title">
                              <a href="#">Mygare store</a> <br />
                              <small>Created 10.08.2014</small>
                            </td>
                            <td>01/08/2014</td>
                            <td>26/09/2014</td>
                            <td class="project-completion">
                              <small>Completion with: 8%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 8%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#"> International Business Machines</a>
                              <br />
                              <small>Created 10.08.2011</small>
                            </td>
                            <td>01/01/2015</td>
                            <td>10/08/2011</td>
                            <td class="project-completion">
                              <small>Completion with: 63%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 63%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#">CSystems, Applications & Products</a>
                              <br />
                              <small>Created 03.07.2016</small>
                            </td>
                            <td>03/07/2016</td>
                            <td>16/09/2016</td>
                            <td class="project-completion">
                              <small>Completion with: 97%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 97%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#"
                                >Tata Consultancy Services(TCS) Limited</a
                              >
                              <br />
                              <small>Created 16.06.2013</small>
                            </td>
                            <td>01/01/2015</td>
                            <td>05/08/2014</td>
                            <td class="project-completion">
                              <small>Completion with: 98%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 98%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#">Symantec Corporation</a> <br />
                              <small>Created 12.09.2015</small>
                            </td>
                            <td>12/09/2015</td>
                            <td>12/10/2015</td>
                            <td class="project-completion">
                              <small>Completion with: 38%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 38%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label label-default">Unactive</span>
                            </td>
                            <td class="project-title">
                              <a href="#">EMC Corporation</a> <br />
                              <small>Created 10.08.2016</small>
                            </td>
                            <td>10/01/2016</td>
                            <td>26/04/2016</td>
                            <td class="project-completion">
                              <small>Completion with: 8%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 8%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#">Adobe Systems Incorporated</a> <br />
                              <small>Created 05.06.2014</small>
                            </td>
                            <td>09/06/2015</td>
                            <td>12/12/2015</td>
                            <td class="project-completion">
                              <small>Completion with: 83%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 83%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#">Intel Corporation</a> <br />
                              <small>Created 10.10.2011</small>
                            </td>
                            <td>10/10/2011</td>
                            <td>12/12/2013</td>
                            <td class="project-completion">
                              <small>Completion with: 97%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 97%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#"> Microsoft Corporation</a> <br />
                              <small>Created 10.09.2016</small>
                            </td>
                            <td>15/09/2019</td>
                            <td>30/09/2016</td>
                            <td class="project-completion">
                              <small>Completion with: 100%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 100%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#">Oracle Corporation</a> <br />
                              <small>Created 10.06.2015</small>
                            </td>
                            <td>10/06/2015</td>
                            <td>01/04/2016</td>
                            <td class="project-completion">
                              <small>Completion with: 30%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 30%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label label-default">Unactive</span>
                            </td>
                            <td class="project-title">
                              <a href="#">Mygare store</a> <br />
                              <small>Created 10.08.2014</small>
                            </td>
                            <td>01/08/2014</td>
                            <td>26/09/2014</td>
                            <td class="project-completion">
                              <small>Completion with: 8%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 8%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#"> International Business Machines</a>
                              <br />
                              <small>Created 10.08.2011</small>
                            </td>
                            <td>01/01/2015</td>
                            <td>10/08/2011</td>
                            <td class="project-completion">
                              <small>Completion with: 63%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 63%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#">CSystems, Applications & Products</a>
                              <br />
                              <small>Created 03.07.2016</small>
                            </td>
                            <td>03/07/2016</td>
                            <td>16/09/2016</td>
                            <td class="project-completion">
                              <small>Completion with: 97%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 97%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#"
                                >Tata Consultancy Services(TCS) Limited</a
                              >
                              <br />
                              <small>Created 16.06.2013</small>
                            </td>
                            <td>01/01/2015</td>
                            <td>05/08/2014</td>
                            <td class="project-completion">
                              <small>Completion with: 98%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 98%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#">Symantec Corporation</a> <br />
                              <small>Created 12.09.2015</small>
                            </td>
                            <td>12/09/2015</td>
                            <td>12/10/2015</td>
                            <td class="project-completion">
                              <small>Completion with: 38%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 38%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label label-default">Unactive</span>
                            </td>
                            <td class="project-title">
                              <a href="#">EMC Corporation</a> <br />
                              <small>Created 10.08.2016</small>
                            </td>
                            <td>10/01/2016</td>
                            <td>26/04/2016</td>
                            <td class="project-completion">
                              <small>Completion with: 8%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 8%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#">Adobe Systems Incorporated</a> <br />
                              <small>Created 05.06.2014</small>
                            </td>
                            <td>09/06/2015</td>
                            <td>12/12/2015</td>
                            <td class="project-completion">
                              <small>Completion with: 83%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 83%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#">Intel Corporation</a> <br />
                              <small>Created 10.10.2011</small>
                            </td>
                            <td>10/10/2011</td>
                            <td>12/12/2013</td>
                            <td class="project-completion">
                              <small>Completion with: 97%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 97%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#"> Microsoft Corporation</a> <br />
                              <small>Created 10.09.2016</small>
                            </td>
                            <td>15/09/2019</td>
                            <td>30/09/2016</td>
                            <td class="project-completion">
                              <small>Completion with: 100%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 100%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#">Oracle Corporation</a> <br />
                              <small>Created 10.06.2015</small>
                            </td>
                            <td>10/06/2015</td>
                            <td>01/04/2016</td>
                            <td class="project-completion">
                              <small>Completion with: 30%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 30%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label label-default">Unactive</span>
                            </td>
                            <td class="project-title">
                              <a href="#">Mygare store</a> <br />
                              <small>Created 10.08.2014</small>
                            </td>
                            <td>01/08/2014</td>
                            <td>26/09/2014</td>
                            <td class="project-completion">
                              <small>Completion with: 8%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 8%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#"> International Business Machines</a>
                              <br />
                              <small>Created 10.08.2011</small>
                            </td>
                            <td>01/01/2015</td>
                            <td>10/08/2011</td>
                            <td class="project-completion">
                              <small>Completion with: 63%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 63%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#">CSystems, Applications & Products</a>
                              <br />
                              <small>Created 03.07.2016</small>
                            </td>
                            <td>03/07/2016</td>
                            <td>16/09/2016</td>
                            <td class="project-completion">
                              <small>Completion with: 97%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 97%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#"
                                >Tata Consultancy Services(TCS) Limited</a
                              >
                              <br />
                              <small>Created 16.06.2013</small>
                            </td>
                            <td>01/01/2015</td>
                            <td>05/08/2014</td>
                            <td class="project-completion">
                              <small>Completion with: 98%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 98%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#">Symantec Corporation</a> <br />
                              <small>Created 12.09.2015</small>
                            </td>
                            <td>12/09/2015</td>
                            <td>12/10/2015</td>
                            <td class="project-completion">
                              <small>Completion with: 38%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 38%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label label-default">Unactive</span>
                            </td>
                            <td class="project-title">
                              <a href="#">EMC Corporation</a> <br />
                              <small>Created 10.08.2016</small>
                            </td>
                            <td>10/01/2016</td>
                            <td>26/04/2016</td>
                            <td class="project-completion">
                              <small>Completion with: 8%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 8%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#">Adobe Systems Incorporated</a> <br />
                              <small>Created 05.06.2014</small>
                            </td>
                            <td>09/06/2015</td>
                            <td>12/12/2015</td>
                            <td class="project-completion">
                              <small>Completion with: 83%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 83%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                          <tr>
                            <td class="project-status">
                              <span class="label btn aqua">Active</span>
                            </td>
                            <td class="project-title">
                              <a href="#">Intel Corporation</a> <br />
                              <small>Created 10.10.2011</small>
                            </td>
                            <td>10/10/2011</td>
                            <td>12/12/2013</td>
                            <td class="project-completion">
                              <small>Completion with: 97%</small>
                              <div class="progress progress-mini">
                                <div
                                  class="progress-bar"
                                  style="width: 97%"
                                ></div>
                              </div>
                            </td>
                            <td class="project-actions">
                              <a class="aqua btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-folder"></i> View
                              </a>
                              <a class="red btn btn-outline btn-sm" href="#"
                                ><i class="fa fa-pencil"></i> Edit
                              </a>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- End projects list -->
          <div class="clearfix"></div>

          <!-- start footer -->
          <?php
          include("include/footer.php");
          ?>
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
    <!--  chartJs js  -->
    <script src="assets/js/vendor/chartJs/Chart.bundle.js"></script>
    <!--timeline_horizontal-->
    <script src="assets/js/vendor/jquery.mobile.custom.min.js"></script>
    <script src="assets/js/vendor/hTimeline.js"></script>
    <!-- amcharts -->
    <script src="assets/js/vendor/amcharts/amcharts.js"></script>
    <script src="assets/js/vendor/amcharts/serial.js"></script>
    <script src="assets/js/vendor/amcharts/pie.js"></script>
    <script src="assets/js/vendor/amcharts/gantt.js"></script>
    <script src="assets/js/vendor/amcharts/funnel.js"></script>
    <script src="assets/js/vendor/amcharts/radar.js"></script>
    <script src="assets/js/vendor/amcharts/amstock.js"></script>
    <script src="assets/js/vendor/amcharts/ammap.js"></script>
    <script src="assets/js/vendor/amcharts/worldLow.js"></script>
    <script src="assets/js/vendor/amcharts/light.js"></script>
    <!-- Peity -->
    <script src="assets/js/vendor/peityJs/jquery.peity.min.js"></script>
    <!-- fullcalendar -->
    <script src="assets/js/vendor/lib/moment.min.js"></script>
    <script src="assets/js/vendor/lib/jquery-ui.custom.min.js"></script>
    <script src="assets/js/vendor/fullcalendar.min.js"></script>
    <!-- icheck -->
    <script src="assets/js/vendor/icheck.js"></script>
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
    <!-- dashboard1 js -->
    <script src="assets/js/dashboard1.js"></script>
    <!-- slimscroll js -->
    <script
      type="text/javascript"
      src="assets/js/vendor/jquery.slimscroll.js"
    ></script>
    <!-- pace js -->
    <script src="assets/js/vendor/pace/pace.min.js"></script>
    <!-- main js -->
    <script src="assets/js/main.js"></script>
    <!-- adminbag demo js-->
    <script src="assets/js/adminbagdemo.js"></script>
    <!-- start theme config -->
    <div class="theme-config">
      <div class="theme-config-box">
        <div class="spin-icon"><i class="fa fa-cogs fa-spin"></i></div>
        <div class="skin-setttings">
          <div class="title">Configuration</div>
          <div class="setings-item">
            <span> Collapse menu </span>
            <div class="switch">
              <div class="onoffswitch">
                <input
                  name="collapsemenu"
                  class="onoffswitch-checkbox"
                  id="collapsemenu"
                  type="checkbox"
                />
                <label class="onoffswitch-label" for="collapsemenu">
                  <span class="onoffswitch-inner"></span>
                  <span class="onoffswitch-switch"></span>
                </label>
              </div>
            </div>
          </div>
          <div class="setings-item">
            <span> Fixed sidebar </span>
            <div class="switch">
              <div class="onoffswitch">
                <input
                  name="fixedsidebar"
                  class="onoffswitch-checkbox"
                  id="fixedsidebar"
                  type="checkbox"
                />
                <label class="onoffswitch-label" for="fixedsidebar">
                  <span class="onoffswitch-inner"></span>
                  <span class="onoffswitch-switch"></span>
                </label>
              </div>
            </div>
          </div>
          <div class="setings-item">
            <span> Header Fixed </span>
            <div class="switch">
              <div class="onoffswitch">
                <input
                  name="headerfixed"
                  class="onoffswitch-checkbox"
                  id="headerfixed"
                  type="checkbox"
                  checked
                />
                <label class="onoffswitch-label" for="headerfixed">
                  <span class="onoffswitch-inner"></span>
                  <span class="onoffswitch-switch"></span>
                </label>
              </div>
            </div>
          </div>
          <div class="setings-item">
            <span> Boxed layout </span>
            <div class="switch">
              <div class="onoffswitch">
                <input
                  name="boxedlayout"
                  class="onoffswitch-checkbox"
                  id="boxedlayout"
                  type="checkbox"
                />
                <label class="onoffswitch-label" for="boxedlayout">
                  <span class="onoffswitch-inner"></span>
                  <span class="onoffswitch-switch"></span>
                </label>
              </div>
            </div>
          </div>
          <div class="setings-item">
            <span> Fixed footer </span>
            <div class="switch">
              <div class="onoffswitch">
                <input
                  name="fixedfooter"
                  class="onoffswitch-checkbox"
                  id="fixedfooter"
                  type="checkbox"
                />
                <label class="onoffswitch-label" for="fixedfooter">
                  <span class="onoffswitch-inner"></span>
                  <span class="onoffswitch-switch"></span>
                </label>
              </div>
            </div>
          </div>
          <div class="setings-item viewAllThemes">
            <span class="skin-name"> <a href="#"> View All Themes </a> </span>
          </div>
          <div class="setings-item gohome">
            <span class="skin-name">
              <a href="http://adminbag-v1.3.bittyfox.com/">
                Go to Lending Page
              </a>
            </span>
          </div>
        </div>
      </div>
    </div>
    <!-- end theme config -->
    <!-- start theme View -->
    <div class="request-form ng-scope">
      <div class="col-md-12">
        <div class="crossrightsingle"><a href="#" class="closeForm"></a></div>
      </div>
      <div class="container">
        <div class="row">
          <div class="col-lg-12 text-center">
            <h2>All Adminbag Themes</h2>
            <hr class="small custom" />
          </div>
        </div>
        <!-- /.row -->
        <div class="hover14 column row">
          <div class="col-lg-4">
            <a
              href="http://adminbag-v1.3.bittyfox.com/default/aqua-black/index.html"
            >
              <figure>
                <img
                  alt=""
                  class="img-responsive"
                  src="../../lendingPage/img/themes/aqua-black.jpg"
                /><samp class="viewDemo">View Demo</samp>
              </figure>
              <span>Aqua Black</span>
            </a>
          </div>
          <div class="col-lg-4">
            <a href="index.html">
              <figure>
                <img
                  alt=""
                  class="img-responsive"
                  src="../../lendingPage/img/themes/dark.jpg"
                /><samp class="viewDemo">View Demo</samp>
              </figure>
              <span>Dark</span>
            </a>
          </div>
          <div class="col-lg-4">
            <a
              href="http://adminbag-v1.3.bittyfox.com/default/dark-blue/index.html"
            >
              <figure>
                <img
                  alt=""
                  class="img-responsive"
                  src="../../lendingPage/img/themes/dark-blue.jpg"
                /><samp class="viewDemo">View Demo</samp>
              </figure>
              <span>Dark Blue</span>
            </a>
          </div>
        </div>
        <div class="hover14 column row">
          <div class="col-lg-4">
            <a
              href="http://adminbag-v1.3.bittyfox.com/default/light/index.html"
            >
              <figure>
                <img
                  alt=""
                  class="img-responsive"
                  src="../../lendingPage/img/themes/light.jpg"
                /><samp class="viewDemo">View Demo</samp>
              </figure>
              <span>Light</span>
            </a>
          </div>
          <div class="col-lg-4">
            <a
              href="http://adminbag-v1.3.bittyfox.com/default/red-black/index.html"
            >
              <figure>
                <img
                  alt=""
                  class="img-responsive"
                  src="../../lendingPage/img/themes/red-black.jpg"
                /><samp class="viewDemo">View Demo</samp>
              </figure>
              <span>Red Black</span>
            </a>
          </div>
          <div class="col-lg-4">
            <a
              href="http://adminbag-v1.3.bittyfox.com/default/green-blue/index.html"
            >
              <figure>
                <img
                  alt=""
                  class="img-responsive"
                  src="../../lendingPage/img/themes/white-blue.jpg"
                /><samp class="viewDemo">View Demo</samp>
              </figure>
              <span>Green Blue</span>
            </a>
          </div>
        </div>
        <!-- /.container -->
      </div>
    </div>
    <!-- End theme View -->
  </body>
</html>
