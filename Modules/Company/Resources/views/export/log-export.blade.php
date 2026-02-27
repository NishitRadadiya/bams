<?php
header('Content-type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename=Customer.xlsx');

?>
<br>
<table style="width:100%" border='1'>
    <tr>
        <th>#</th>
        <th>IP</th>
        <th>Rqeuest From</th>
        <th>Action By</th>
        <th>Action </th>
        <th>Action Value</th>
        <th>Remark</th>
        <th>Log Date</th>
    </tr>
    @if (isset($data) && !empty($data))
        @foreach ($data as $raw)
            <?php
            $audit_type = '-';
            if ($raw->user_type == 'Modules\Admin\Entities\CompanyUser') {
                $audit_type = 'Company';
            } elseif ($raw->user_type == 'Modules\Company\Entities\VendorMaster') {
                $audit_type = 'Vendor';
            }
            $audit_type = '-';
            if ($raw->request_from == 0) {
                $request_from = 'Mobile';
            } elseif ($raw['request_from'] == 1) {
                $request_from = 'Web';
            }
            
            ?>
            <tr>
                <td>{{ $raw->log_id }}</td>
                <td>{{ $raw->log_ip }}</td>
                <td><?php echo $request_from; ?></td>
                <td>{{ $raw->requested_by_name }}</td>
                <td>{{ $raw->action }}</td>
                <td>{{ $raw->action_value }}</td>
                <td>{{ $raw->remark }}</td>
                <td>{{ $raw->log_date }}</td>
            </tr>
        @endforeach
    @endif
</table>
