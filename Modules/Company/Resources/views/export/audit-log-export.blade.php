<?php
header('Content-type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename=Customer.xlsx');

?>
<br>
<table style="width:100%" border='1'>
    <tr>
        <th>#</th>
        <th>Action By</th>
        <th>User Type</th>
        <th>Event</th>
        <th>Audit Type </th>
        <th>Audit Value</th>
        <th>Date </th>
        <th>IP</th>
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
            ?>
            <tr>
                <td>{{ $raw->id }}</td>
                <td>{{ $raw->requested_by_name }}</td>
                <td><?php echo $audit_type; ?></td>
                <td>{{ $raw->event }}</td>
                <td>{{ $raw->auditable_type }}</td>
                <td>{{ $raw->auditable_id }}</td>
                <td>{{ $raw->created_at }}</td>
                <td>{{ $raw->ip_address }}</td>
            </tr>
        @endforeach
    @endif
</table>
