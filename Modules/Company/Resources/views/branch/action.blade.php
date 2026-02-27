@CompanyRole(5003)
	<a href="{{ route('company.branch.edit', ['id' => encode($row['id'])]) }}" class="btn-edit"><i class="fa fa-edit"></i></a>
@endCompanyRole
@CompanyRole(5004)
	<button type="button" value="{{ encode($row['id']) }}" class="btn btn-sm p-0 btn-delete btn-link"><i class="fa fa-trash"></i></button>
@endCompanyRole