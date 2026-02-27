@CompanyRole(2061)
    @if (!is_null($row->document_exit))
        <a title="View PO Document" id="po-dashboard" data-value="{{ encode($row->id) }}" data-toggle='tooltip'
            class="text-primary text-center view-details text-sm">
            <i class="fa fa-file" aria-hidden="true"></i>
        </a>
    @endif
@endCompanyRole

@CompanyRole(2060)
    <a title="View PO PDF" data-toggle='tooltip' href="{{ url('api/company/po-pdf') }}/{{ encode($row['id']) }}"
        target="_blank" class="text-primary text-center view-details text-sm"
        data-title="{{ __('company::po.po_number') }}# {{ $row->po_number }}"><i class="fa fa-file-pdf-o"
            aria-hidden="true"></i></a>
@endCompanyRole
