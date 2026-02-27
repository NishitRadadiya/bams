@extends('vendor::layouts.layout')

@section('title', 'Dashboard')

@section('content')
<div class="card">
  <div class="card-header">
    <h4 class="card-title">Welcome</h4>
  </div>
  <div class="card-body">
    <div class="card-text">
    </div>
  </div>
</div>
<div class="row">
  <div class="col-xl-6">
      <div class="card card-statistics">
        <div class="card-header">
            <h4 class="card-title">Quotation</h4>
        </div>
        <div class="card-body statistics-body">
            <div class="row text-center">
                <div class="col-xl-3 col-sm-6 col-12 mb-2 mb-sm-0">
                    <a href="{{route('vendor.users.quotation.index')}}">
                        <div class="card counter">
                            <i class="fa fa-users fa-2x"></i>
                            <h2 class="timer count-title count-number fw-bolder mb-0" data-to="1700" data-speed="1500">{{$quotation_count}}</h2>
                            <p class="count-text ">Total</p>
                        </div>
                    </a>
                </div>
            </div>
          </div>
      </div>
  </div>
  <div class="col-xl-6 col-md-12 col-12">
    <div class="card card-statistics">
      <div class="card-header">
          <h4 class="card-title">Purchase Order</h4>
      </div>
      <div class="card-body statistics-body">
        <div class="row text-center">
            <div class="col-xl-3 col-sm-3 col-6">
                <a href="{{route('vendor.po.list')}}">
                    <div class="card counter">
                        <i class="fa fa-clock-o fa-2x"></i>
                        <h2 class="timer count-title count-number fw-bolder mb-0" data-to="1700" data-speed="1500">{{$po_acknowledge_success_count}}</h2>
                        <p class="count-text ">Acknowledge</p>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-3 col-6">
                <a href="{{route('vendor.po.list')}}">
                    <div class="card counter">
                        <i class="fa fa-code fa-2x"></i>
                        <h2 class="timer count-title count-number fw-bolder mb-0" data-to="100" data-speed="1500">{{$po_acknowledge_pending_count}}</h2>
                        <p class="count-text ">Acknowledge Pending</p>
                    </div>
                </a>
            </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-6">
    <div class="card card-statistics">
      <div class="card-header">
          <h4 class="card-title">Invoice</h4>
      </div>
      <div class="card-body statistics-body">
        <div class="row text-center">
            <div class="col-xl-3 col-sm-6 col-12 mb-2 mb-sm-0">
                <a href="{{route('vendor.po.invoice-list',['status' => encode(0)])}}">
                    <div class="card counter">
                        <i class="fa fa-clock-o fa-2x"></i>
                        <h2 class="timer count-title count-number fw-bolder mb-0" data-to="1700" data-speed="1500">{{$invoice_pending_count}}</h2>
                        <p class="count-text ">Pending</p>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6 col-12 mb-2 mb-sm-0">
                <a href="{{route('vendor.po.invoice-list',['status' => encode(1)])}}">
                    <div class="card counter">
                        <i class="fa fa-check fa-2x"></i>
                        <h2 class="timer count-title count-number fw-bolder mb-0" data-to="100" data-speed="1500">{{$invoice_approve_count}}</h2>
                        <p class="count-text ">Approved</p>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6 col-12 mb-2 mb-sm-0">
                <a href="{{route('vendor.po.invoice-list',['status' => encode(2)])}}">
                    <div class="card counter">
                        <i class="fa fa-window-close fa-2x"></i>
                        <h2 class="timer count-title count-number fw-bolder mb-0" data-to="11900" data-speed="1500">{{$invoice_reject_count}}</h2>
                        <p class="count-text ">Rejected</p>
                    </div>
                </a>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@include('admin::layouts.panels.formvalidation')

@push('page-js')
<style>
.counter {
    background-color:#f1f1f1;
    padding: 20px 0;
    border-radius: 5px;
}

.count-title {
    font-size: 25px;
    font-weight: normal;
    margin-top: 10px;
    margin-bottom: 0;
    text-align: center;
}

.count-text {
    font-size: 13px;
    font-weight: bolder;
    margin-top: 10px;
    margin-bottom: 0;
    text-align: center;
}

.fa-2x {
    margin: 0 auto;
    float: none;
    display: table;
    color: #4ad1e5;
}
</style>
  <script type="text/javascript">

    $(window).on('load', function () {
          'use strict';

          var chartWrapper = $('.chartjs'),
            doughnutChartEx1 = $('.doughnut-chart-ex1'),
            doughnutChartEx2 = $('.doughnut-chart-ex2');

          // Color Variables
          var primaryColorShade = '#836AF9',
            yellowColor = '#ffe800',
            successColorShade = '#28dac6',
            warningColorShade = '#ffe802',
            warningLightColor = '#FDAC34',
            infoColorShade = '#299AFF',
            greyColor = '#4F5D70',
            blueColor = '#2c9aff',
            blueLightColor = '#84D0FF',
            greyLightColor = '#EDF1F4',
            tooltipShadow = 'rgba(0, 0, 0, 0.25)',
            lineChartPrimary = '#666ee8',
            lineChartDanger = '#ff4961',
            labelColor = '#6e6b7b',
            grid_line_color = 'rgba(200, 200, 200, 0.2)'; // RGBA color helps in dark layout
            if (chartWrapper.length) {
                chartWrapper.each(function () {
                  $(this).wrap($('<div style="height:' + this.getAttribute('data-height') + 'px"></div>'));
                });
            }
            Chart.elements.Rectangle.prototype.draw = function () {
            var ctx = this._chart.ctx;
            var viewVar = this._view;
            var left, right, top, bottom, signX, signY, borderSkipped, radius;
            var borderWidth = viewVar.borderWidth;
            var cornerRadius = 20;
            if (!viewVar.horizontal) {
              left = viewVar.x - viewVar.width / 2;
              right = viewVar.x + viewVar.width / 2;
              top = viewVar.y;
              bottom = viewVar.base;
              signX = 1;
              signY = top > bottom ? 1 : -1;
              borderSkipped = viewVar.borderSkipped || 'bottom';
            } else {
              left = viewVar.base;
              right = viewVar.x;
              top = viewVar.y - viewVar.height / 2;
              bottom = viewVar.y + viewVar.height / 2;
              signX = right > left ? 1 : -1;
              signY = 1;
              borderSkipped = viewVar.borderSkipped || 'left';
            }

            if (borderWidth) {
              var barSize = Math.min(Math.abs(left - right), Math.abs(top - bottom));
              borderWidth = borderWidth > barSize ? barSize : borderWidth;
              var halfStroke = borderWidth / 2;
              var borderLeft = left + (borderSkipped !== 'left' ? halfStroke * signX : 0);
              var borderRight = right + (borderSkipped !== 'right' ? -halfStroke * signX : 0);
              var borderTop = top + (borderSkipped !== 'top' ? halfStroke * signY : 0);
              var borderBottom = bottom + (borderSkipped !== 'bottom' ? -halfStroke * signY : 0);
              if (borderLeft !== borderRight) {
                top = borderTop;
                bottom = borderBottom;
              }
              if (borderTop !== borderBottom) {
                left = borderLeft;
                right = borderRight;
              }
            }

            ctx.beginPath();
            ctx.fillStyle = viewVar.backgroundColor;
            ctx.strokeStyle = viewVar.borderColor;
            ctx.lineWidth = borderWidth;
            var corners = [
              [left, bottom],
              [left, top],
              [right, top],
              [right, bottom]
            ];

            var borders = ['bottom', 'left', 'top', 'right'];
            var startCorner = borders.indexOf(borderSkipped, 0);
            if (startCorner === -1) {
              startCorner = 0;
            }

            function cornerAt(index) {
              return corners[(startCorner + index) % 4];
            }

            var corner = cornerAt(0);
            ctx.moveTo(corner[0], corner[1]);

            for (var i = 1; i < 4; i++) {
              corner = cornerAt(i);
              var nextCornerId = i + 1;
              if (nextCornerId == 4) {
                nextCornerId = 0;
              }

              var nextCorner = cornerAt(nextCornerId);

              var width = corners[2][0] - corners[1][0],
                height = corners[0][1] - corners[1][1],
                x = corners[1][0],
                y = corners[1][1];

              var radius = cornerRadius;

              if (radius > height / 2) {
                radius = height / 2;
              }
              if (radius > width / 2) {
                radius = width / 2;
              }

              if (!viewVar.horizontal) {
                ctx.moveTo(x + radius, y);
                ctx.lineTo(x + width - radius, y);
                ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
                ctx.lineTo(x + width, y + height - radius);
                ctx.quadraticCurveTo(x + width, y + height, x + width, y + height);
                ctx.lineTo(x + radius, y + height);
                ctx.quadraticCurveTo(x, y + height, x, y + height);
                ctx.lineTo(x, y + radius);
                ctx.quadraticCurveTo(x, y, x + radius, y);
              } else {
                ctx.moveTo(x + radius, y);
                ctx.lineTo(x + width - radius, y);
                ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
                ctx.lineTo(x + width, y + height - radius);
                ctx.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
                ctx.lineTo(x + radius, y + height);
                ctx.quadraticCurveTo(x, y + height, x, y + height);
                ctx.lineTo(x, y + radius);
                ctx.quadraticCurveTo(x, y, x, y);
              }
            }

            ctx.fill();
            if (borderWidth) {
              ctx.stroke();
            }
          };

          // Doughnut Chart
          // --------------------------------------------------------------------
          if (doughnutChartEx1.length) {
            var vendor_po_complete_count  = parseInt($('#vendor_po_complete_count').val());
            var vendor_po_reject_count    = parseInt($('#vendor_po_reject_count').val());
            var vendor_po_pending_count   = parseInt($('#vendor_po_pending_count').val());
            var vendor_po_closed_count  = parseInt($('#vendor_po_closed_count').val());
            var vendor_po_checked_count    = parseInt($('#vendor_po_checked_count').val());
            var vendor_po_verified_count   = parseInt($('#vendor_po_verified_count').val());
            var vendor_po_expired_count   = parseInt($('#vendor_po_expired_count').val());
            var vendor_po_count           = [vendor_po_complete_count,vendor_po_reject_count,vendor_po_pending_count,vendor_po_closed_count,vendor_po_checked_count,vendor_po_verified_count,vendor_po_expired_count];
            var doughnutExample = new Chart(doughnutChartEx1, {
              type: 'doughnut',
              options: {
                responsive: true,
                maintainAspectRatio: false,
                responsiveAnimationDuration: 500,
                cutoutPercentage: 60,
                legend: { display: false },
                tooltips: {
                  callbacks: {
                    label: function (tooltipItem, data) {
                      var label = data.datasets[0].labels[tooltipItem.index] || '',
                        value = data.datasets[0].data[tooltipItem.index];
                      var output = ' ' + label + ' : ' + value;
                      return output;
                    }
                  },
                  // Updated default tooltip UI
                  shadowOffsetX: 1,
                  shadowOffsetY: 1,
                  shadowBlur: 8,
                  shadowColor: tooltipShadow,
                  backgroundColor: window.colors.solid.white,
                  titleFontColor: window.colors.solid.black,
                  bodyFontColor: window.colors.solid.black
                }
              },
              data: {
                datasets: [
                  {
                    labels: ['Approved', 'Rejected', 'Pending', 'Closed', 'Checked', 'Verified', 'Expired'],
                    data: vendor_po_count,
                    backgroundColor: [successColorShade, warningLightColor, window.colors.solid.primary,labelColor,greyColor,blueColor,blueLightColor],
                    borderWidth: 0,
                    pointStyle: 'rectRounded'
                  }
                ]
              }
            });
          }

           // Doughnut Chart
          // --------------------------------------------------------------------
          if (doughnutChartEx2.length) {
            var vendor_po_invoice_complete_count  = parseInt($('#vendor_po_invoice_complete_count').val());
            var vendor_po_invoice_pending_count   = parseInt($('#vendor_po_invoice_pending_count').val());
            var vendor_po_invoice_reject_count    = parseInt($('#vendor_po_invoice_reject_count').val());
            var vendor_po_invoice_count           = [vendor_po_invoice_complete_count,vendor_po_invoice_reject_count,vendor_po_invoice_pending_count];
            var doughnutExample = new Chart(doughnutChartEx2, {
              type: 'doughnut',
              options: {
                responsive: true,
                maintainAspectRatio: false,
                responsiveAnimationDuration: 500,
                cutoutPercentage: 60,
                legend: { display: false },
                tooltips: {
                  callbacks: {
                    label: function (tooltipItem, data) {
                      var label = data.datasets[0].labels[tooltipItem.index] || '',
                        value = data.datasets[0].data[tooltipItem.index];
                      var output = ' ' + label + ' : ' + value;
                      return output;
                    }
                  },
                  // Updated default tooltip UI
                  shadowOffsetX: 1,
                  shadowOffsetY: 1,
                  shadowBlur: 8,
                  shadowColor: tooltipShadow,
                  backgroundColor: window.colors.solid.white,
                  titleFontColor: window.colors.solid.black,
                  bodyFontColor: window.colors.solid.black
                }
              },
              data: {
                datasets: [
                  {
                    labels: ['Approved', 'Rejected', 'Pending'],
                    data: vendor_po_invoice_count,
                    backgroundColor: [successColorShade, warningLightColor, window.colors.solid.primary],
                    borderWidth: 0,
                    pointStyle: 'rectRounded'
                  }
                ]
              }
            });
          }
    });
  </script>
@endpush