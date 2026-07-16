		<?php
				function sanitize($data){
						   return mysql_real_escape_string($data);
				    }
				function fname_from_id($user_id){

				   $user_id = sanitize($user_id);
				   return mysql_result(mysql_query(" SELECT `fname` FROM `users` WHERE `user_id` = '$user_id' "), 0, `fname`);
				}


						function lname_from_id($user_id){

				   $user_id = sanitize($user_id);
				   return mysql_result (mysql_query(" SELECT `lname` FROM `users` WHERE `user_id` = '$user_id' "), 0, `lname`);
				}


						function regno_from_id($user_id){

				   $user_id = sanitize($user_id);
				   return mysql_result (mysql_query(" SELECT `regno` FROM `users` WHERE `user_id` = '$user_id' "), 0, `regno`);
				}
		?>