<link rel="stylesheet" type="text/css" href="modules/css/modal.min.css">
<div class="modal_password hidden" id="password_modal" style="hidden">
	<div class="modal-content">
		<span class="close-button_password">&times;</span>
		<br>当前笔记访问设置<br>
		<span id="inputboxLocation"></span><button class="submit" id="submitpwd" onclick="submitPassword();">保存设置</button><br>
		<input type="checkbox" id="allowReadOnlyView" name="allowReadOnlyView" value="1" title="允许访客直接只读访问当前页面"> 允许访客直接只读访问<br>
		<small>开启后，当前笔记可直接通过只读页面访问，不再要求单页密码；在全站密码模式下，它也会成为公开只读例外。</small><br>
		<span id="removePassword" style="display:none">
				<br><a onclick='passwordRemove();'>移除当前笔记密码</a>
				<input type="hidden" id="hdnRemovePassword" name="hdnRemovePassword" value=""><br>
		</span>
		<span id="pwdMessage" style="color: red;"><br></span>
		<br><a onclick='window.open("passwordHelp.html");'>查看密码保护说明</a>
	</div>
</div>
