<?php
namespace App\Libraries;
/**
 * 	This is Email library based on PHPMailer..
 *	We have replaced this email library with Codeigniter email library
 *	Developer: Jyoti Chauhan
 */
require_once APPPATH . 'Libraries/PHPMailer/PHPMailerAutoload.php';
use PHPMailer;
class Send_email {

	private $main_app_url;
	private $mail_data;
	private $mail_header;
	private $SMTPDebug;
	function __construct(){
		$this->main_app_url = getenv('main_app_url');
		$this->SMTPDebug = 0; 
	}

	/**
	*	Process email sending 
	*	@param: 
	*/
	public function process_email($email_data = array() ,$email_header = array(), $smtp_details = null ,$attachment = null ){
		//return TRUE;
		if(empty($email_data) || 
	          !isset($email_data['USER_DISPLAY_NAME']) || 
	              !isset($email_data['BODY_MESSAGE']))
	    {
	      return array(
	      				'state'	=> FALSE,
	      				'message' => sprintf(lang('Email.requiredField'), 'Email Data')
	      			);
	    }

	    if(empty($email_header)){
	      return array(
	      				'state'	=> FALSE,
	      				'message' => sprintf(lang('Email.requiredField'), 'Email Header')
	      			);
	    }


	    $this->mail_data = $email_data;
	    $this->mail_header = $email_header;
	    if(!empty($attachment)){
	    	
	    		$this->mail_attachment = $attachment;
	    }

	    return $this->_do_send_email($smtp_details);
	}


	/**
	*	Create data and send email to users
	*	@param:
	*/
	private function _do_send_email($smtp_details){
		/*$academy_data = get_academy_data();
		$email_content = get_email_template($this->mail_data, $academy_data);*/
		$mail = new PHPMailer(true);
		//Enable SMTP debugging. 
		$mail->SMTPDebug = $this->SMTPDebug;                               
		//Set PHPMailer to use SMTP.
		$mail->isSMTP();            
		//Set SMTP host name                          
		//Set this to true if SMTP host requires authentication to send email
		$mail->SMTPAuth = TRUE;                          
		//Provide username and password     
		/*$mail->Username = EMAIL_SMTP_USER;                 
		$mail->Password = EMAIL_SMTP_PASSWORD;  */
		
		/*if(!empty($smtp_details['smtp_host'])){
			$mail->Host = $smtp_details['smtp_host'];
			$mail->Username =  $smtp_details['smtp_user'];                 
			$mail->Password = $smtp_details['smtp_pass'];
			$mail->From =  $smtp_details['smtp_from_email'];
			$mail->SMTPSecure = $smtp_details['smtp_encryption'];                           
			$mail->Port = $smtp_details['smtp_port']; 
		} else {
			$mail->Host = EMAIL_SMTP_HOST;
			$mail->Username =  EMAIL_SMTP_USER;                 
			$mail->Password = EMAIL_SMTP_PASSWORD; 
			$mail->From =  EMAIL_SMTP_USER;
			$mail->SMTPSecure = EMAIL_SMTP_CRYPTO;                           
			$mail->Port = EMAIL_SMTP_PORT;
		}  */                               
			$mail->Host = EMAIL_SMTP_HOST;
			$mail->Username =  EMAIL_SMTP_USER;                 
			$mail->Password = EMAIL_SMTP_PASSWORD; 
			$mail->From =  EMAIL_SMTP_USER;
			$mail->SMTPSecure = EMAIL_SMTP_CRYPTO;                           
			$mail->Port = EMAIL_SMTP_PORT;

		//If SMTP requires TLS encryption then set it
		//Set TCP port to connect to 

		/*$mail->From = $this->CI->config->item('from_email');*/
	
		/*$mail->FromName = $this->CI->config->item('from_name');*/
		$mail->FromName = 'Team Cabinet';

		$mail->addAddress($this->mail_header['to_email'], $this->mail_data['USER_DISPLAY_NAME']);

		$mail->isHTML(TRUE);

		$mail->LE = "\r\n";

		// Below code is just for Window .. comment for linus system
		//$email_content = str_replace("\n", "\r\n", $email_content);
		/*$body = '';
				$body .='<html>';
				$body .='<body>';
				$body .='<table>';
				$body .='<tr><td style="background:#000;" attr="td">';
				
				$body .='</td></tr>';
				$body .='<tr><td>Hello,<br><br>Greetings!!!</td></tr>';		 
				$body .= '<tr><td>'.$this->mail_data['BODY_MESSAGE'].'</tr>';
				$body .= '<tr><td>Regards,<br>Team Cabinets</td></tr>';
				$body .='</table>';
				$body .='</body>';
				$body .='</html>';*/
		$mail->Subject = $this->mail_header['subject'];
		$mail->Body = $this->mail_data['BODY_MESSAGE'];
		/*$mail->AltBody = $email_content;*/

		if(!empty($this->mail_attachment)){
			$mail_attachments = $this->mail_attachment;
		    $mail->AddAttachment($mail_attachments);
	
		}
		

	if(!$mail->send()) {
	    // error_log("Mailer Error: " . $mail->ErrorInfo);
			return array(
						'state'		=> FALSE,
						'message'	=> "Unable to send email. Please check the error ".$mail->ErrorInfo
					);
		} 
		else 
		{
		    return array(
						'state'		=> TRUE,
						'message'	=> "Email Sent successfully."
					);
		}

		return FALSE;
	}

}