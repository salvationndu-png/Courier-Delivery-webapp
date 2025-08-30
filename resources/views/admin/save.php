







<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Corperate Cargo</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css">
<link rel='stylesheet' href='//maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css'>
 
</head>
<body>


<style>body {
  background: #EEE;
  /* font-size:0.9em !important; */
}

.invoice {
  background: #fff;
  width: 970px !important;
  margin: 50px auto;
}
.invoice .invoice-header {
  padding: 25px 25px 15px;
}
.invoice .invoice-header h1 {
  margin: 0;
}
.invoice .invoice-header .media .media-body {
  font-size: 0.9em;
  margin: 0;
}
.invoice .invoice-body {
  border-radius: 10px;
  padding: 25px;
  background: #FFF;
}
.invoice .invoice-footer {
  padding: 15px;
  font-size: 0.9em;
  text-align: center;
  color: #999;
}

.logo {
  max-height: 70px;
  border-radius: 10px;
}

.dl-horizontal {
  margin: 0;
}
.dl-horizontal dt {
  float: left;
  width: 80px;
  overflow: hidden;
  clear: left;
  text-align: right;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.dl-horizontal dd {
  margin-left: 90px;
}

.rowamount {
  padding-top: 15px !important;
}

.rowtotal {
  font-size: 1.3em;
}

.colfix {
  width: 12%;
}

.mono {
  font-family: monospace;
}</style>

<div class="container invoice">
  <div class="invoice-header">
    <div class="row">
      <div class="col-xs-8">
        <h1>Invoice <small>With Credit</small></h1>
        <h4 class="text-muted"> Date: {{date('M d, Y ', strtotime($data->created_at))}}</h4>
      </div>
      <div class="col-xs-4">
        <div class="media">
          <div class="media-left">
            <img class="media-object logo" src="/shipping/img/logo.png" />
          </div>
         
        </div>
      </div>
    </div>
  </div>
  <div class="invoice-body">
    <div class="row">
      <div class="col-xs-5">
        <div class="panel panel-default">
          <div class="panel-heading">
            <h3 class="panel-title">Company Details</h3>
          </div>
          <div class="panel-body">
            <dl class="dl-horizontal">
              <dt>Name</dt>
              <dd><strong>Corperate Cargo</strong></dd>
              <dt>Industry</dt>
              <dd>Shipment Services</dd>
              <!-- <dt>Address</dt>
              <dd>Field 3, Moon</dd>
              <dt>Phone</dt>
              <dd>123.4456.4567</dd> -->
              <dt>Email</dt>
              <dd>corperatecargo@gmail.com</dd>
              <!-- <dt>Tax NO</dt>
              <dd class="mono">123456789</dd>
              <dt>Tax Office</dt>
              <dd>A' Moon</dd> -->
          </div>
        </div>
      </div>
      <div class="col-xs-7">
        <div class="panel panel-default">
          <div class="panel-heading">
            <h3 class="panel-title">Customer Details</h3>
          </div>
          <div class="panel-body">
            <dl class="dl-horizontal">
              <dt>Invoice ID</dt>
              <dd> #0{{$data->id}}</dd>
              <hr>
              <dt>Product</dt>
              <dd>{{$data->item}}</dd>
              <hr>
              <dt>#TrackingID </dt>
              <dd><strong style="color:red;">{{$data->trackid}}</strong></dd>
              <!-- <dt>Phone</dt>
              <dd>(425) 882-8080</dd>
              <dt>Email</dt>
              <dd>contact@microsoft.com</dd>
              <dt>Tax NO</dt>
              <dd class="mono">123456789</dd>
              <dt>&nbsp;</dt>
              <dd>&nbsp;</dd> -->
          </div>
        </div>
      </div>
    </div>
    <div class="panel panel-default">
      <div class="panel-heading">
        <h3 class="panel-title">Services / Products</h3>
      </div>
      <table class="table table-bordered table-condensed">
        <thead>
          <tr>
            <th>Item / Details</th>
            <th class="text-center colfix">Weight</th>
            <th class="text-center colfix">Quantity</th>
            <th class="text-center colfix">Transport</th>
            <th class="text-center colfix">Initial Location</th>
            <th class="text-center colfix">Current Location</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>
              Giving you
              

              <small class="text-muted">the best logistics service</small>
            </td>
            <td class="text-right">
              <span class="mono">{{$data->Weight}}</span>
              

              <!-- <small class="text-muted">Before Tax</small> -->
            </td>
            <td class="text-right">
              <span class="mono">{{$data->pieces}}</span>
              

              <!-- <small class="text-muted">18 Units</small> -->
            </td>
            <td class="text-right">
              <span class="mono">{{$data->transport}}</span>
              

              <small class="text-muted">Special Cargo</small>
            </td>
            <td class="text-right">
              <span class="mono">{{$data->port1}}</span>
              

              <!-- <small class="text-muted">VAT 20%</small> -->
            </td>
            <td class="text-right">
              <strong class="mono">{{$data->clocation}}</strong>
              

              <!-- <small class="text-muted mono">$16,200.00</small> -->
            </td>
          </tr>

          <tr>
            <td>
             Final Destination

              <!-- <small class="text-muted">Now you may sit</small> -->
            </td>
            <td class="text-right">
              <span class="mono">{{$data->port2}}</span>
              

              <!-- <small class="text-muted">Before Tax</small> -->
            </td>
            <td class="text-right">
              <span class="mono"></span>
              

              <small class="text-muted"></small>
            </td>
            <td class="text-right">
              <span class="mono"></span>
              

              <small class="text-muted">-</small>
            </td>
            <td class="text-right">
              <span class="mono"></span>
              

              <small class="text-muted"></small>
            </td>
            <td class="text-right">
              <strong class="mono"></strong>
              

              <small class="text-muted mono"></small>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="panel panel-default">
      <table class="table table-bordered table-condensed">
        <thead>
          <tr>
            <td class="text-center col-xs-1">Departure</td>
            <td class="text-center col-xs-1">Time</td>
            <td class="text-center col-xs-1">Arrival</td>
            <td class="text-center col-xs-1">Time</td>
            <td class="text-center col-xs-1">Status</td>
          </tr>
        </thead>
        <tbody>
          <tr>
            <th class="text-center rowtotal mono">{{date('M d, Y ', strtotime($data->fdate))}}</th>
            <th class="text-center rowtotal mono">{{date('h: i A ', strtotime($data->ftime))}} </th>
            <th class="text-center rowtotal mono">{{date('M d, Y ', strtotime($data->sdate))}}</th>
            <th class="text-center rowtotal mono">{{date('h: i A ', strtotime($data->stime))}}</th>
            <th class="text-center rowtotal mono">{{$data->status}}</th>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="row">
      <div class="col-xs-7">
        <div class="panel panel-default">
          <div class="panel-body">
            <i>Comments / Notes</i>
            <hr style="margin:3px 0 5px" /> {{$data->message}}
          </div>
        </div>
      </div>
      <div class="col-xs-5">
        <!-- <div class="panel panel-default">
          <div class="panel-heading">
            <h3 class="panel-title">Payment Method</h3>
          </div>
          <div class="panel-body">
            <p>For your convenience, you may deposite the final ammount at one of our banks</p>
            <ul class="list-unstyled">
              <li>Alpha Bank - <span class="mono">MO123456789456123</span></li>
              <li>Beta Bank - <span class="mono">MO123456789456123</span></li>
              <li>Gamma Bank - <span class="mono">MO123456789456123</span></li>
            </ul>
          </div>
        </div> -->
      </div>
    </div>

  </div>
  <div class="invoice-footer">
    Thank you for choosing our services.
    
 We hope to see you again soon
    

    <strong>~Corperate Cargo Services~</strong>
  </div>
</div>



</body>
</html>