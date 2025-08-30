<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corperate Cargo</title>
    
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css"> -->
<link rel='stylesheet' href='//maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css'>
<link href="shipping/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-color: #F6F6F6; 
            margin: 0;
            padding: 0;
        }
        h1,h2,h3,h4,h5,h6{
            margin: 0;
            padding: 0;
        }
        p{
            margin: 0;
            padding: 0;
        }
        .container{
            width: 80%;
            margin-right: auto;
            margin-left: auto;
        }
        .brand-section{
           background-color: #0d1033;
           padding: 10px 40px;
        }
        .logo{
            width: 50%;
        }

        .row{
            display: flex;
            flex-wrap: wrap;
        }
        .col-6{
            width: 50%;
            flex: 0 0 auto;
        }
        .text-white{
            color: #fff;
        }
        .company-details{
            float: right;
            text-align: right;
        }
        .body-section{
            padding: 16px;
            border: 1px solid gray;
        }
        .heading{
            font-size: 20px;
            margin-bottom: 08px;
        }
        .sub-heading{
            color: #262626;
            margin-bottom: 05px;
        }
        table{
            background-color: #fff;
            width: 100%;
            border-collapse: collapse;
        }
        table thead tr{
            border: 1px solid #111;
            background-color: #f2f2f2;
        }
        table td {
            vertical-align: middle !important;
            text-align: center;
        }
        table th, table td {
            padding-top: 08px;
            padding-bottom: 08px;
        }
        .table-bordered{
            box-shadow: 0px 0px 5px 0.5px gray;
        }
        .table-bordered td, .table-bordered th {
            border: 1px solid #dee2e6;
        }
        .text-right{
            text-align: end;
        }
        .w-20{
            width: 20%;
        }
        .float-right{
            float: right;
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
}
    </style>
</head>
<body>

    <div class="container">
        <div class="brand-section">
            <div class="row">
                <div class="col-6">
                    <h3 style="font-size:12px" class="text-white">Corperate Cargo Services</h3>
                </div>
                <div class="col-6">
                    <div class="company-details">
                        <!-- <p class="text-white">assdad asd  asda asdad a sd</p>
                        <p class="text-white">assdad asd asd</p>
                        <p class="text-white">+91 888555XXXX</p> -->
                    </div>
                </div>
            </div>
        </div>

        <div class="body-section">
            <div class="row">
                <div class="col-6">
                    <h2 style="font-size:12px" class="heading">Invoice No.  #0{{$data->id}}</h2>
                    <strong style="font-size:12px" class="sub-heading">Tracking No. <strong style="color:red;"> {{$data->trackid}}</strong></strong>
                    <p><strong style="padding-top:3vh;font-size:12px" class="sub-heading">Order Date: {{date('M d, Y ', strtotime($data->created_at))}} </strong></p>
                    <!-- <p class="sub-heading">Email Address: customer@gfmail.com </p> -->
                </div>
                <div class="col-6">
                
                </div>
            </div>
        </div>
      

        <div class="body-section">


        <div class="panel panel-default">
      <div class="panel-heading">
        <h3 style="font-size:12px" class="panel-title">Services / Products</h3>
      </div>
      <table class="table table-bordered table-condensed">
        <thead>
          <tr>
            <th style="font-size:12px">Item / Details</th>
            <th style="font-size:12px" class="text-center colfix">Weight</th>
            <th style="font-size:12px" class="text-center colfix">Quantity</th>
            <th style="font-size:12px" class="text-center colfix">Transport</th>
            <th style="font-size:12px" class="text-center colfix">Initial Location</th>
            <th style="font-size:12px" class="text-center colfix">Current Location</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>
             
              

            <small style="font-size:12px;" class="text-muted"> Giving you the best logistics service</small>
            </td>
            <td class="text-right">
              <span style="font-size:12px" class="mono">{{$data->Weight}}</span>
              

              <!-- <small class="text-muted">Before Tax</small> -->
            </td>
            <td class="text-right">
              <span style="font-size:12px" class="mono">{{$data->pieces}}</span>
              

              <!-- <small class="text-muted">18 Units</small> -->
            </td>
            <td class="text-right">
              <span style="font-size:12px" class="mono">{{$data->transport}}</span>
              

              <!-- <small class="text-muted">Special Cargo</small> -->
            </td>
            <td class="text-right">
              <span style="font-size:12px" class="mono">{{$data->port1}}</span>
              

              <!-- <small class="text-muted">VAT 20%</small> -->
            </td>
            <td class="text-right">
              <strong style="font-size:12px" class="mono">{{$data->clocation}}</strong>
              

              <!-- <small class="text-muted mono">$16,200.00</small> -->
            </td>
          </tr>

          <tr>
            <td style="font-size:12px">
             Final Destination

              <!-- <small class="text-muted">Now you may sit</small> -->
            </td>
            <td class="text-right">
              <span style="font-size:12px" class="mono">{{$data->port2}}</span>
              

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
            <td style="font-size:12px" class="text-center col-xs-1">Departure</td>
            <td style="font-size:12px" class="text-center col-xs-1">Time</td>
            <td style="font-size:12px" class="text-center col-xs-1">Arrival</td>
            <td style="font-size:12px" class="text-center col-xs-1">Time</td>
            <td style="font-size:12px" class="text-center col-xs-1">Status</td>
          </tr>
        </thead>
        <tbody>
          <tr>
            <th style="font-size:12px" class="text-center rowtotal mono">{{date('M d, Y ', strtotime($data->fdate))}}</th>
            <th style="font-size:12px" class="text-center rowtotal mono">{{date('h: i A ', strtotime($data->ftime))}} </th>
            <th style="font-size:12px" class="text-center rowtotal mono">{{date('M d, Y ', strtotime($data->sdate))}}</th>
            <th style="font-size:12px" class="text-center rowtotal mono">{{date('h: i A ', strtotime($data->stime))}}</th>
            <th style="font-size:12px" class="text-center rowtotal mono">{{$data->status}}</th>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="row">
      <div class="col-xs-7">
        <div class="panel panel-default">
          <div class="panel-body">
            <i style="font-size:12px">Comments / Notes</i>
            <hr style="margin:3px 0 5px; font-size:12px !important;" /> {{$data->message}}
          </div>
        </div>
      </div>
      







<!-- 
            <h3 class="heading">Ordered Item</h3>
            <br>
            <table class="table-bordered">
                <thead>
                 
                </thead>
                <tbody>
                    <tr>
                    <th class="w-20">Quantity</th>

                      
                        <td>{{$data->pieces}}</td>
                     
                    </tr>
                    <tr>
                
                    <tr>
                    <th class="w-20">Transport Meduim</th>

                      
                        <td>{{$data->transport}}</td>
                     
                    </tr>
                    <tr>
                    <th class="w-20">Inicial Location</th>

                      
                        <td>{{$data->port1}}</td>
                     
                    </tr>
                    <tr>
                    <th class="w-20">Current Location</th>

                      
                        <td>{{$data->clocation}}</td>
                     
                    </tr>
                    <th class="w-20">Final Location</th>

                      
                        <td>{{$data->port2}}</td>
                     
                    </tr>
                    <tr>
                    <th scope="row">Departure Date</th>
                    <td> {{date('M d, Y ', strtotime($data->fdate))}}</td>
               </tr>
                <tr>
                    <th scope="row">Departure Time</th>
                    <td> {{date('h: i A ', strtotime($data->ftime))}} </td>
               </tr>
                <tr>
                    <th scope="row">Arrival Date</th>
                    <td>{{date('M d, Y ', strtotime($data->sdate))}}</td>

               </tr>
                <tr>
                    <th scope="row">Arrival Time</th>
                    <td>{{date('h: i A ', strtotime($data->stime))}}</td>

               </tr>
               
               <tr>
                    <th scope="row">Status</th>
                    <td>{{$data->status}}</td>

               </tr>
            
                <tr>
                    <th scope="row">Message</th>
                    <td>{{$data->message}}</td>

               </tr> -->
                    <!-- <tr>
                        <td colspan="3" class="text-right">Sub Total</td>
                        <td> 10.XX</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-right">Tax Total %1X</td>
                        <td> 2</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-right">Grand Total</td>
                        <td> 12.XX</td>
                    </tr> -->
                </tbody>
            </table>
            <br>
            <!-- <h3 class="heading">Payment Status: Paid</h3>
            <h3 class="heading">Payment Mode: Cash on Delivery</h3> -->
        </div>

        <div class="body-section">
            <p style="font-size:12px">
              Conditions of Service -
              <p style="font-size:9px">
               1. This is a specilized courier service, Individuals and cooperative bodies abusing the privilage of this service shall be procecuted accordingly, Senders and Receivers are all liable.
              </p>
              <p style="font-size:9px">2. Receivers of consignment shall be required to provide solid proof of identification.</p>
           <p style="font-size:9px">
            3. This company is not bound by law to operate.
           </p>
            </p>
        </div>      
        <div class="body-section">
            <p style="font-size:12px">&copy; Copyright - Corperate Cargo. All rights reserved. 
                <a href="https://coperatecargo.com" class="float-right">corperatecargo.com</a>
            </p>
        </div>      
    </div>      

</body>
</html>




