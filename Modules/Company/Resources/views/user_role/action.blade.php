<?php 
$linkArr=array();
if(ValidateTransactionAccess($CompanyTransaction->TrnUserRoleEdit,false,0,$user_type) == PERMISSION_ACCESS_CODE)
{
	$linkArr[]= "<a title=\"Edit User Role\" href=\"".route('company.manage-role',['role_id'=>$row->encid])."\" onclick=\"javascript:return editrow(this);\"><i class=\"fa fa-edit fa-1_3x\"></i></a>";
}
if(ValidateTransactionAccess($CompanyTransaction->TrnUserRoleDelete,false,0,$user_type) == PERMISSION_ACCESS_CODE)
{
	$linkArr[]= "<a href=\"javascript:;\"  title=\"Remove User Role\" data-toggle=\"modal\" onclick=\"javascript:return deleterow(this);\" data-id=\"".$row->encid."\"><i class=\"fa fa-trash fa-1_3x\"></i></a>";
}
if(ValidateTransactionAccess($CompanyTransaction->TrnUserRights,false,0,$user_type) == PERMISSION_ACCESS_CODE)
{
	$linkArr[]= "<a href=\"".route('company.user-group-rights',['group_id'=>$row->encid])."\"  title=\" MAnage User Rights\"><i class=\"fa fa-user fa-1_3x\"></i></a>";	
	
}
echo join(" ",$linkArr);
?>