<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class AdminTransaction extends Model
{
		protected $table    = "admintransaction";

		/**
		* reserverd transection ids for admin section
		*/
		public $TrnAdminUserList            = 1001;
		public $TrnAdminUserModify          = 1002;
		public $TrnAdminUserChangeProfile   = 1003;
		public $TrnUserRights               = 1004;
		public $TrnAdminIPList              = 1005;
		public $TrnAdvancedUserRights       = 1006;
		public $TrnAdminLogReport           = 1007;
		public $TrnWelcomeAdmin             = 1008;
		public $TrnEditAdminUser            = 1009;
		public $TrnDeleteAdminUser          = 1010;
		public $TrnViewAdminUserPass        = 1011;
		public $TrnCopyUserRights           = 1017;

		/** GROUP MASTER RIGHTS */
		public $TrnList_Role                = 1012;
		public $TrnAdd_Role                 = 1013;
		public $TrnEdit_Role                = 1014;
		public $TrnDelete_Role              = 1015;
		public $TrnManage_Role_Rights       = 1016;
		/* END */

		public $TrnLogList                  = 1;

		/** PARAMETER MASTER RIGHTS */
		public $TrnParameterList            = 14;
		public $TrnParameterAdd             = 15;
		public $TrnParameterEdit            = 16;
		public $TrnParameterDelete          = 17;
		public $TrnParameterTypeAdd         = 18;
		public $TrnParameterTypeEdit        = 19;
		public $TrnParameterTypeDelete      = 20;
		/* END */

		/** DOCUMENTS MASTER RIGHTS */
		public $TrnList_Documents			= 2001;
		public $TrnAdd_Documents			= 2002;
		public $TrnEdit_Documents			= 2003;
		public $TrnHistory_Documents		= 2004;
		public $TrnDelete_Documents			= 2005;
		public $TrnForward_Documents		= 2006;
		/** DOCUMENTS MASTER RIGHTS */

		/**
		 * Generates menu variable in Session according to rights given to the user.
		 */
		public function getModuleWisePermission()
		{
				$MenuGroupItems     = $this->getMenuGroups();
				$SELECT_SQL         = " SELECT ".
																	RDADMIN_TBL_TRNGROUPS.".trngroupid AS trngroupid, ".
																	RDADMIN_TBL_TRNGROUPS.".trngrouptitle AS trngrouptitle, ".
																	RDADMIN_TBL_TRNGROUPS.".menu_icon AS menu_icon, ".
																	RDADMIN_TBL_TRNSACTION.".trnid AS trnid, ".
																	RDADMIN_TBL_TRNSACTION.".trnname AS trnname, ".
																	RDADMIN_TBL_TRNSACTION.".pageurl AS pageurl, ".
																	RDADMIN_TBL_TRNSACTION.".menutitle AS trntitle, ".
																	RDADMIN_TBL_TRNSACTION.".insubmenu AS insubmenu ".
														" FROM ".
																	RDADMIN_TBL_TRNGROUPS.", ".
																	RDADMIN_TBL_TRNSACTION.
														" WHERE ".
																	RDADMIN_TBL_TRNGROUPS.".trngroupid = ".RDADMIN_TBL_TRNSACTION.".trngroupid ".
																" AND ".
																	RDADMIN_TBL_TRNSACTION.".showtrnflg='Y' ".
														" GROUP BY ".
																RDADMIN_TBL_TRNSACTION.".trnid ".
														" ORDER BY ".
																	RDADMIN_TBL_TRNGROUPS.".trngroupid, ".
																	RDADMIN_TBL_TRNGROUPS.".trngrouporder, ".
																	RDADMIN_TBL_TRNGROUPS.".trngrouptitle, ".
																	RDADMIN_TBL_TRNSACTION.".menuorder, ".
																	RDADMIN_TBL_TRNSACTION.".trnname";
				$menuItem       = DB::select(DB::raw($SELECT_SQL));
				if (!empty($menuItem)) {
						foreach ($menuItem as $Item) {
								$MenuGroupItems[$Item->trngroupid]->childs[] = array(   "trngroupid"        => $Item->trngroupid,
																																				 "trngrouptitle"    => $Item->trngrouptitle,
																																				 "menu_icon"        => $Item->menu_icon,
																																				 "trnid"            => $Item->trnid,
																																				 "trnname"          => $Item->trnname,
																																				 "pageurl"          => $Item->pageurl,
																																				 "trntitle"         => $Item->trntitle,
																																				 "insubmenu"        => $Item->insubmenu);
						}
				}
				return $MenuGroupItems;
		}

		function getMenuGroups()
		{
				$rowarray   = array();
				$SELECT_SQL = " SELECT ".RDADMIN_TBL_TRNGROUPS.".*
												FROM ".RDADMIN_TBL_TRNGROUPS."
												ORDER BY ".RDADMIN_TBL_TRNGROUPS.".trngrouporder ASC, ".RDADMIN_TBL_TRNGROUPS.".trngroupid ASC ";
				$MenuGroups   = DB::select(DB::raw($SELECT_SQL));
				if (!empty($MenuGroups)) {
						foreach ($MenuGroups as $MenuGroup) {
								$MenuGroup->childs = array();
								$rowarray[$MenuGroup->trngroupid] = $MenuGroup;
						}
				}
				return $rowarray;
		}
}