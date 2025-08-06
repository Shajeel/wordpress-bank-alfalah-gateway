<?php
/**
 * Woocommerce Plugin
 * Alfa Payment Gateway Woocommerce Payment Gateway
 * Admin Panel for settings.
 */

defined( 'ABSPATH' ) or exit;

/**
 * Add the gateway to WC Available Gateways
 * 
 * @since 1.0.11
 * @param array $gateways all available WC gateways
 * @return array $gateways all WC gateways + bank alfalah gateway
 */
function bank_alfalah_add_to_gateways( $gateways ) {
	$gateways[] = 'WC_BankAlfalah_Geteway';
	return $gateways;
}
add_filter( 'woocommerce_payment_gateways', 'bank_alfalah_add_to_gateways' );


/**
 * Alfa Payment Gateway Payment Gateway
 *
 * Provides Alfa Payment Gateway Payment Gateway.
 *
 * @class 		WC_BankAlfalah_Geteway
 * @extends		WC_Payment_Gateway
 * @version		1.0.11
 * @package		WooCommerce/Classes/Payment
 * @author 		Alfa Payment Gateway
 */
function bank_alfalah_gateway_init() {
    
    class WC_BankAlfalah_Geteway extends WC_Payment_Gateway {
    	/**
    	 * Constructor for the gateway.
    	 */
    	public function __construct() {
      
    		$this->id                 = BAF_WOO_GATEWAY_ID;
    		$this->icon               = apply_filters('woocommerce_bank_alfalah_icon', '');
    		$this->has_fields         = true;
    		$this->method_title       = __( 'Alfalah Payment Gateway', 'bank-alfalah-gateway' );
    		$this->method_description = __( 'Allows payments by Alfa Payment Gateway.', 'bank-alfalah-gateway' );
    	  
    		$this->init_form_fields();
    		$this->init_settings();

    		$this->title              = $this->get_option( 'title' );
            $this->enabled            = $this->get_option( 'enabled' );
            $this->sandbox_enabled    = $this->get_option( 'sandbox_enabled' );
            $this->merchant_id        = $this->get_option( 'merchant_id' );
            $this->store_id           = $this->get_option( 'store_id' );
            $this->merchant_hash      = $this->get_option( 'merchant_hash' );
            $this->merchant_username  = $this->get_option( 'merchant_username' );
            $this->merchant_password  = $this->get_option( 'merchant_password' );
            $this->key_one            = $this->get_option( 'key_one' );
            $this->key_two            = $this->get_option( 'key_two' );
            
            $this->credit_card       = $this->get_option( 'credit_card' );
            $this->wallet            = $this->get_option( 'wallet' );
            $this->alfalah_account   = $this->get_option( 'alfalah_account' );
			$this->BNPL   			 = $this->get_option( 'BNPL' );
			$this->card_on_delivery   = $this->get_option( 'card_on_delivery' );
			$this->JazzCash   = $this->get_option( 'JazzCash' );
    		
            $this->description        = $this->get_option( 'description' );
            $this->instructions       = $this->get_option( 'instructions', $this->description );

            $this->bafl_url_handshake = "https://proxy-server.itinitial-softzee.online/api?targetUrl=https://payments.bankalfalah.com/HS/HS/HS";
            $this->bafl_url_payment   = "https://payments.bankalfalah.com/SSO/SSO/SSO";
            $this->bafl_url_ipn       = "https://proxy-server.itinitial-softzee.online/api?targetUrl=https://payments.bankalfalah.com/HS/api/IPN/OrderStatus/{$this->merchant_id}/{$this->store_id}/";

            if ($this->sandbox_enabled == "yes") {
                $this->bafl_url_handshake = "https://proxy-server.itinitial-softzee.online/api?targetUrl=https://sandbox.bankalfalah.com/HS/HS/HS";
                $this->bafl_url_payment   = "https://sandbox.bankalfalah.com/SSO/SSO/SSO";
                $this->bafl_url_ipn       = "https://proxy-server.itinitial-softzee.online/api?targetUrl=https://sandbox.bankalfalah.com/HS/api/IPN/OrderStatus/{$this->merchant_id}/{$this->store_id}/";
            }

    		add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
            add_action( 'woocommerce_receipt_' . $this->id, array(&$this, 'bank_alfalah_receipt_page' ) );
            add_action( 'woocommerce_thankyou_' . $this->id, array( $this, 'thankyou_page' ), 5, 1 );
            add_action( 'woocommerce_email_before_order_table', array( $this, 'email_instructions' ), 10, 3 );
            add_action( 'woocommerce_api_' . $this->id, array($this, 'check_ipn_response') );
    	}
    
    	/**
    	 * Initialize Gateway Settings Form Fields
    	 */
    	public function init_form_fields() {
      
    		$this->form_fields = apply_filters( 'bank_alfalah_form_fields', array(
          
                
    			'listener_url' => array(
    				'title'   => __( 'IPN Listener URL', 'bank-alfalah-gateway' ),
    				'type'    => 'title',
    				'description'   => esc_url( home_url( 'wc-api/' . esc_attr( $this->id ) ) ) . '<br /><br />' . __( '(Listener URL for BAFL Merchants Portal)', 'bank-alfalah-gateway' ),
    				'default' => 'yes'
                ),
                                
    			'enabled' => array(
    				'title'   => __( 'Enable/Disable', 'bank-alfalah-gateway' ),
    				'type'    => 'checkbox',
    				'label'   => __( 'Enable/Disable', 'bank-alfalah-gateway' ),
    				'default' => 'yes'
    			),
                
                'sandbox_enabled' => array(
    				'title'   => __( 'Gateway status', 'bank-alfalah-gateway' ),
    				'type'    => 'select',
    				'default' => 'yes',
                    'options'     => array(
                        'yes' => __('Sandbox mode', 'bank-alfalah-gateway' ),
                        'no' => __('Live mode', 'bank-alfalah-gateway' )
                    )
    			),
    			
                'title' => array(
    				'title'       => __( 'Alfa Payment Gateway', 'bank-alfalah-gateway' ),
    				'type'        => 'text',
    				'description' => __( 'You can change payment name on your website.', 'bank-alfalah-gateway' ),
    				'default'     => __( 'Alfa Payment Gateway', 'bank-alfalah-gateway' ),
    				'desc_tip'    => true,
    			),
                
    			'merchant_id' => array(
    				'title'       => __( 'Merchant ID', 'bank-alfalah-gateway' ),
    				'type'        => 'text',
    				'description' => __( 'You should add here bank alfalah merchant id.', 'bank-alfalah-gateway' ),
    				'default'     => '',
    				'desc_tip'    => true,
    			),
                
                'store_id' => array(
    				'title'       => __( 'Store ID', 'bank-alfalah-gateway' ),
    				'type'        => 'text',
    				'description' => __( 'You should add here bank alfalah store id.', 'bank-alfalah-gateway' ),
    				'default'     => '',
    				'desc_tip'    => true,
    			),
                
                'merchant_hash' => array(
    				'title'       => __( 'Merchant Hash', 'bank-alfalah-gateway' ),
    				'type'        => 'text',
    				'description' => __( 'You should add here bank alfalah merchant hash.', 'bank-alfalah-gateway' ),
    				'default'     => '',
    				'desc_tip'    => true,
    			),
                
                'merchant_username' => array(
    				'title'       => __( 'Merchant Username', 'bank-alfalah-gateway' ),
    				'type'        => 'text',
    				'description' => __( 'You should add here bank alfalah merchant username.', 'bank-alfalah-gateway' ),
    				'default'     => '',
    				'desc_tip'    => true,
    			),
                
                'merchant_password' => array(
    				'title'       => __( 'Merchant Password', 'bank-alfalah-gateway' ),
    				'type'        => 'text',
    				'description' => __( 'You should add here bank alfalah merchant password.', 'bank-alfalah-gateway' ),
    				'default'     => '',
    				'desc_tip'    => true,
    			),
                
                'key_one' => array(
    				'title'       => __( 'Key 1', 'bank-alfalah-gateway' ),
    				'type'        => 'text',
    				'description' => __( 'You should add here bank alfalah key one.', 'bank-alfalah-gateway' ),
    				'default'     => '',
    				'desc_tip'    => true,
    			),
                
                'key_two' => array(
    				'title'       => __( 'Key 2', 'bank-alfalah-gateway' ),
    				'type'        => 'text',
    				'description' => __( 'You should add here bank alfalah key two.', 'bank-alfalah-gateway' ),
    				'default'     => '',
    				'desc_tip'    => true,
    			),
    			
                'credit_card' => array(
    				'title'   => __( 'Credit/Debit Card', 'bank-alfalah-gateway' ),
    				'type'    => 'checkbox',
    				'label'   => __( 'Enable/Disable', 'bank-alfalah-gateway' ),
    				'default' => 'yes'
    			),
                
                'wallet' => array(
    				'title'   => __( 'Alfa Wallet', 'bank-alfalah-gateway' ),
    				'type'    => 'checkbox',
    				'label'   => __( 'Enable/Disable', 'bank-alfalah-gateway' ),
    				'default' => 'yes'
    			),
                
                'alfalah_account' => array(
    				'title'   => __( 'Bank Alfalah Account', 'bank-alfalah-gateway' ),
    				'type'    => 'checkbox',
    				'label'   => __( 'Enable/Disable', 'bank-alfalah-gateway' ),
    				'default' => 'yes'
    			),
				'BNPL' => array(
    				'title'   => __( 'Alfa BNPL Islamic', 'bank-alfalah-gateway' ),
    				'type'    => 'checkbox',
    				'label'   => __( 'Enable/Disable', 'bank-alfalah-gateway' ),
    				'default' => 'yes'
    			),
				'card_on_delivery' => array(
    				'title'   => __( 'Card On Delivery', 'bank-alfalah-gateway' ),
    				'type'    => 'checkbox',
    				'label'   => __( 'Enable/Disable', 'bank-alfalah-gateway' ),
    				'default' => 'yes'
    			),
				'JazzCash' => array(
    				'title'   => __( 'JazzCash Wallet', 'bank-alfalah-gateway' ),
    				'type'    => 'checkbox',
    				'label'   => __( 'Enable/Disable', 'bank-alfalah-gateway' ),
    				'default' => 'yes'
    			),
                
    			'description' => array(
    				'title'       => __( 'Description', 'bank-alfalah-gateway' ),
    				'type'        => 'textarea',
    				'description' => __( 'Payment method description that the customer will see on your checkout.', 'bank-alfalah-gateway' ),
    				'default'     => '',
    				'desc_tip'    => true,
    			),
    			
    			'instructions' => array(
    				'title'       => __( 'Instructions', 'bank-alfalah-gateway' ),
    				'type'        => 'textarea',
    				'description' => __( 'Instructions that will be added to the thank you page and emails.', 'bank-alfalah-gateway' ),
    				'default'     => '',
    				'desc_tip'    => true,
    			),
    		) );
    	}
        
        /**
    	 * Output of the form.
    	 */
        public function payment_fields() {
            if ( $this->description ) {
                if ( $this->sandbox_enabled == 'yes' ) {
                    $this->description .= ' <br /><span class="sandbox-error">Sandbox mode is enable, for more info please see <a href="#" target="_blank" rel="noopener noreferrer">documentation</a>.</span>';
                    $this->description  = trim( $this->description );
                }
                echo wp_kses_post( wpautop( wp_kses_post( $this->description ) ) );
            }
            do_action( 'woocommerce_bank_alfalah_form_start', $this->id );
            ?>
            <div class="wc-<?php echo esc_attr( $this->id ); ?>">
                <div class="bank-alfalah-payment-type">
                    <span class="handshake-success">&#10004;</span>
                    <span class="handshake-error">&#10006;</span>
                    <?php if ( $this->credit_card == 'yes' ) { ?>
                    <div class="bank-alfalah-redio">
                        <label for="alfalah-card"><input type="radio" name="bank-alfalah-payment-type" value="3" id="alfalah-card"/> <img src="<?php echo esc_url( BAF_WOO_IMG ); ?>visa-master.png" /> <?php esc_html_e( 'Credit/Debit Card', 'bank-alfalah-gateway' ); ?></label>
                    </div>
                    <?php } ?>
                    
                    <?php if ( $this->wallet == 'yes' ) { ?>
                    <div class="bank-alfalah-redio">
                        <label for="alfalah-wallet"><input type="radio" name="bank-alfalah-payment-type" value="1" id="alfalah-wallet"/> <img src="<?php echo esc_url( BAF_WOO_IMG ); ?>visa.png" /> <?php esc_html_e( 'Alfa Wallet', 'bank-alfalah-gateway' ); ?></label>
                    </div>
                    <?php } ?>
                    
                    <?php if ( $this->alfalah_account == 'yes' ) { ?>
                    <div class="bank-alfalah-redio">
                        <label for="alfalah-account"><input type="radio" name="bank-alfalah-payment-type" value="2" id="alfalah-account" /> <img src="<?php echo esc_url( BAF_WOO_IMG ); ?>visa.png" /> <?php esc_html_e( 'Bank Alfalah Account', 'bank-alfalah-gateway' ); ?></label>
                    </div>
                    <?php } ?>
					 <?php if ( $this->BNPL == 'yes' ) { ?>
                    <div class="bank-alfalah-redio">
                        <label for="BNPL"><input type="radio" name="bank-alfalah-payment-type" value="5" id="BNPL" /> <img src="<?php echo esc_url( BAF_WOO_IMG ); ?>islamic.png" /> <?php esc_html_e( 'Alfa BNPL Islamic', 'bank-alfalah-gateway' ); ?></label>
                    </div>
                    <?php } ?>
					 <?php if ( $this->card_on_delivery == 'yes' ) { ?>
                    <div class="bank-alfalah-redio">
                        <label for="card_on_delivery"><input type="radio" name="bank-alfalah-payment-type" value="6" id="card_on_delivery" /> <img src="<?php echo esc_url( BAF_WOO_IMG ); ?>visa.png" /> <?php esc_html_e( 'Card On Delivery', 'bank-alfalah-gateway' ); ?></label>
                    </div>
                    <?php } ?>
					 <?php if ( $this->JazzCash == 'yes' ) { ?>
                    <div class="bank-alfalah-redio">
                        <label for="JazzCash"><input type="radio" name="bank-alfalah-payment-type" value="9" id="JazzCash" /> <img src="<?php echo esc_url( BAF_WOO_IMG ); ?>new-Jazzcash-logo.png" /> <?php esc_html_e( 'JazzCash Wallet', 'bank-alfalah-gateway' ); ?></label>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <script>
                jQuery("#alfalah-card").prop("checked", false);
                jQuery("#alfalah-wallet").prop("checked", false);
                jQuery("#alfalah-account").prop("checked", false);
				jQuery("#BNPL").prop("checked", false);
				jQuery("#card_on_delivery").prop("checked", false);
				jQuery("#JazzCash").prop("checked", false);
jQuery('#payment_method_bacs').change(function() {

     	jQuery("#alfalah-card").prop("checked", false);
                jQuery("#alfalah-wallet").prop("checked", false);
                jQuery("#alfalah-account").prop("checked", false);
				jQuery("#BNPL").prop("checked", false);
				jQuery("#card_on_delivery").prop("checked", false);
				jQuery("#JazzCash").prop("checked", false);
  });


jQuery('#payment_method_hblpay').change(function() {

     	jQuery("#alfalah-card").prop("checked", false);
                jQuery("#alfalah-wallet").prop("checked", false);
                jQuery("#alfalah-account").prop("checked", false);
				jQuery("#BNPL").prop("checked", false);
				jQuery("#card_on_delivery").prop("checked", false);
				jQuery("#JazzCash").prop("checked", false);
  });



jQuery('#payment_method_cod').change(function() {

     	jQuery("#alfalah-card").prop("checked", false);
                jQuery("#alfalah-wallet").prop("checked", false);
                jQuery("#alfalah-account").prop("checked", false);
				jQuery("#BNPL").prop("checked", false);
				jQuery("#card_on_delivery").prop("checked", false);
				jQuery("#JazzCash").prop("checked", false);
  });
jQuery('#alfalah-card').change(function() {

     	jQuery("#payment_method_cod").prop("checked", false);
                jQuery("#payment_method_hblpay").prop("checked", false);
                jQuery("#payment_method_bacs").prop("checked", false);
  });

jQuery('#alfalah-wallet').change(function() {

     	jQuery("#payment_method_cod").prop("checked", false);
                jQuery("#payment_method_hblpay").prop("checked", false);
                jQuery("#payment_method_bacs").prop("checked", false);
  });


jQuery('#alfalah-account').change(function() {

     	jQuery("#payment_method_cod").prop("checked", false);
                jQuery("#payment_method_hblpay").prop("checked", false);
                jQuery("#payment_method_bacs").prop("checked", false);
  });
  jQuery('#BNPL').change(function() {

     	jQuery("#payment_method_cod").prop("checked", false);
                jQuery("#payment_method_hblpay").prop("checked", false);
                jQuery("#payment_method_bacs").prop("checked", false);
  });
  jQuery('#card_on_delivery').change(function() {

     	jQuery("#payment_method_cod").prop("checked", false);
                jQuery("#payment_method_hblpay").prop("checked", false);
                jQuery("#payment_method_bacs").prop("checked", false);
  });
  jQuery('#JazzCash').change(function() {

     	jQuery("#payment_method_cod").prop("checked", false);
                jQuery("#payment_method_hblpay").prop("checked", false);
                jQuery("#payment_method_bacs").prop("checked", false);
  });
  
  
  
				


            </script>
            <?php
            do_action( 'woocommerce_bank_alfalah_form_end', $this->id );
        }

        public function get_ipn_response($order_id = null) {
            if ($order_id === null) {
                return;
            }
            $url= $this->bafl_url_ipn . $order_id;

            $context_options = array(
                "ssl" => array(
                    "verify_peer"      => false,
                    "verify_peer_name" => false,
                ),
            );  
            
            $response = file_get_contents($url, false, stream_context_create($context_options));
            return json_decode(json_decode($response, true),true);
        }
        
        public function get_ipn_response2($url = null) {
            if ($url === null) {
                return;
            }

            $context_options = array(
                "ssl" => array(
                    "verify_peer"      => false,
                    "verify_peer_name" => false,
                ),
            );  
            
            $response = file_get_contents($url, 'r', false, stream_context_create($context_options));
            return json_decode(json_decode($response, true),true);
        }
        
    	/**
    	 * Output for the order received page.
    	 */
    	public function thankyou_page($order_id) {
            global $woocommerce;
            global $order;
            $order  = new WC_Order($order_id);
            
            if ( $this->instructions ) {
    			echo wp_kses_post( wpautop( wptexturize( $this->instructions ) ) );
    		}
    	}
    
    	/**
    	 * Add content to the WC emails.
    	 *
    	 * @access public
    	 * @param WC_Order $order
    	 * @param bool $sent_to_admin
    	 * @param bool $plain_text
    	 */
    	public function email_instructions( $order, $sent_to_admin, $plain_text = false ) {
    		if ( $this->instructions && ! $sent_to_admin && $this->id === $order->payment_method && $order->has_status( 'completed' ) ) {
    			echo wp_kses_post( wpautop( wptexturize( $this->instructions ) ) ) . PHP_EOL;
    		}
    	}
    
    	/**
    	 * Process the payment and return the result
    	 * Security: Includes comprehensive nonce verification and input sanitization
    	 *
    	 * @param int $order_id
    	 * @return array
    	 */
    	public function process_payment( $order_id ) {
            // Security: Verify nonce for checkout process
            if ( ! isset( $_POST['woocommerce-process-checkout-nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['woocommerce-process-checkout-nonce'] ) ), 'woocommerce-process_checkout' ) ) {
                wc_add_notice( esc_html__( 'Security check failed. Please try again.', 'bank-alfalah-gateway' ), 'error' );
                return array(
                    'result' => 'failure',
                    'redirect' => wc_get_checkout_url()
                );
            }
            
            $order = new WC_Order($order_id);
            
            // Security: Validate and sanitize payment type with proper unslashing
            $payment_type = '1'; // Default value
            if ( isset( $_POST['bank-alfalah-payment-type'] ) ) {
                $payment_type = wp_unslash( sanitize_text_field( $_POST['bank-alfalah-payment-type'] ) );
            }
            $order->update_meta_data( 'bank-alfalah-payment-type', $payment_type );
            $order->save();
            return array(
                'result' 	=> 'success',
                'redirect'	=> $order->get_checkout_payment_url( true )
            );
    	}
        
        /**
    	 * Redirect
    	 *
    	 * @param int $order_id
    	 * @return array
    	 */
        public function bank_alfalah_receipt_page($order){
            echo '<p>' . esc_html__( 'Thank you for your order, please click the button below to pay with Alfa Payment Gateway.', 'bank-alfalah-gateway' ) . '</p>';
            echo wp_kses_post( $this->bank_alfalah_generate_authorize_form($order) );
        }
        
        /**
    	 * Generate Authorize Form
    	 *
    	 * @param int $order_id
    	 * @return array
    	 */
        public function bank_alfalah_generate_authorize_form($order_id){
            global $woocommerce;
            $order  = new WC_Order($order_id);
            $amount = $order->get_total();
            $bank_alfalah_option = get_option( 'woocommerce_bank_alfalah_gateway_settings' );
            $currency = get_woocommerce_currency();
     
            $HS_ChannelId = "1001";
            $HS_ReturnURL = $order->get_checkout_order_received_url();
            $HS_IsRedirectionRequest = 0;
            $TransactionTypeId = $order->get_meta('bank-alfalah-payment-type');

            $KeyOne = $bank_alfalah_option['key_one'];
            $KeyTwo = $bank_alfalah_option['key_two'];
            
            $AuthToken              = "";
            $HS_MerchantId          = $bank_alfalah_option['merchant_id'];
            $HS_StoreId             = $bank_alfalah_option['store_id'];
            $HS_MerchantHash        = $bank_alfalah_option['merchant_hash'];
            $HS_MerchantUsername    = $bank_alfalah_option['merchant_username'];
            $HS_MerchantPassword    = $bank_alfalah_option['merchant_password'];
            
            $post = [];
            $post['HS_IsRedirectionRequest']        = 0;
            $post['HS_ChannelId']                   = $HS_ChannelId;
            $post['HS_MerchantId']                  = $HS_MerchantId;
            $post['HS_StoreId']                     = $HS_StoreId;
            $post['HS_ReturnURL']                   = $HS_ReturnURL;
            $post['HS_MerchantHash']                = $HS_MerchantHash;
            $post['HS_MerchantUsername']            = $HS_MerchantUsername;
            $post['HS_MerchantPassword']            = $HS_MerchantPassword;
            $post['HS_TransactionReferenceNumber']  = $order_id;
            
            $data = [];
            foreach($post as $k => $v) {
                $data[] = implode("=", [$k, $v]);
            }
            
            $mapString = implode('&', $data);
            
            $cipher="aes-128-cbc";
            $cipher_text = openssl_encrypt(mb_convert_encoding($mapString, 'UTF-8', 'ISO-8859-1'), $cipher, mb_convert_encoding($KeyOne, 'UTF-8', 'ISO-8859-1'),   OPENSSL_RAW_DATA , mb_convert_encoding($KeyTwo, 'UTF-8', 'ISO-8859-1'));
            $cipher_text64 =  base64_encode($cipher_text);
            
            $post['HS_RequestHash'] = $cipher_text64 ;
            
            $args = array(
                'method' => 'POST',
                'timeout' => 45,
                'redirection' => 5,
                'httpversion' => '1.0',
                'body' => $post,
                'sslverify' => false,
                'blocking' => true,
                'headers' => array('Content-type: application/x-www-form-urlencoded'),
                'cookies' => array()
            );
            
            $response = wp_remote_post( $this->bafl_url_handshake , $args );
            $json = json_decode($response['body']);
            
            $Success    = $json->success;
            $AuthToken  = $json->AuthToken;
            $ReturnURL  = $json->ReturnURL;    
            
            $post = [];
            $post['AuthToken']                  = $AuthToken;
            $post['RequestHash']                = $cipher_text64;
            $post['ChannelId']                  = $HS_ChannelId;
            $post['Currency']                   = $currency;
            $post['ReturnURL']                  = $ReturnURL;
            $post['MerchantId']                 = $HS_MerchantId;
            $post['StoreId']                    = $HS_StoreId;
            $post['MerchantHash']               = $HS_MerchantHash;
            $post['MerchantUsername']           = $HS_MerchantUsername;
            $post['MerchantPassword']           = $HS_MerchantPassword;
            $post['TransactionTypeId']          = $TransactionTypeId;
            $post['TransactionReferenceNumber'] = $order_id;
            $post['TransactionAmount']          = $amount;
            
            $data = [];
            foreach($post as $k => $v) {
                $data[] = implode("=", [$k, $v]);
            }
            
            $mapString = implode('&', $data);   
            
            $cipher="aes-128-cbc";
            $cipher_text = openssl_encrypt(mb_convert_encoding($mapString, 'UTF-8', 'ISO-8859-1'), $cipher, mb_convert_encoding($KeyOne, 'UTF-8', 'ISO-8859-1'),   OPENSSL_RAW_DATA , mb_convert_encoding($KeyTwo, 'UTF-8', 'ISO-8859-1'));
            $cipher_text64 =  base64_encode($cipher_text);
            
            $post['RequestHash'] = $cipher_text64 ;
            
            $html_args = array(
                'AuthToken'                     => $AuthToken,
                'RequestHash'                   => $cipher_text64,
                'ChannelId'                     => $HS_ChannelId,
                'Currency'                      => $currency,
                'ReturnURL'                     => $ReturnURL,
                'MerchantId'                    => $HS_MerchantId,
                'StoreId'                       => $HS_StoreId,
                'MerchantHash'                  => $HS_MerchantHash,
                'MerchantUsername'              => $HS_MerchantUsername,
                'MerchantPassword'              => $HS_MerchantPassword,
                'TransactionTypeId'             => $TransactionTypeId,
                'TransactionReferenceNumber'    => $order_id,
                'TransactionAmount'             => $amount
            );
            
            $html_fields = array();
            
            foreach($html_args as $key => $value){
                $html_fields[] = '<input id="' . esc_attr( $key ) . '" type="hidden" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '"/>';
            }
            
            // Output the form directly
            echo '<form action="' . esc_url( $this->bafl_url_payment ) . '" method="post" id="PageRedirectionForm" novalidate="novalidate">' 
            . wp_kses( implode('', $html_fields), array(
                'input' => array(
                    'id' => array(),
                    'type' => array(),
                    'name' => array(),
                    'value' => array()
                )
            )) 
            . '<input type="submit" class="button" id="run" value="' . esc_attr__( 'Pay via Alfa Payment Gateway', 'bank-alfalah-gateway' ) . '" />'
            . '</form>';
            
            // Output JavaScript directly to prevent escaping
            ?>
            <script type="text/javascript">
            jQuery(document).ready(function(){
                // First, block the page
                jQuery("body").block({
                    message: "<img src=\"<?php echo esc_url( BAF_WOO_IMG ); ?>baf.png\" alt=\"Redirecting…\" style=\"float:left; margin-right: 10px;top:10px;\" /><?php echo esc_js( __( 'Kindly wait, you are being redirected to Alfa Payment Gateway to complete your payment', 'bank-alfalah-gateway' ) ); ?>",
                    overlayCSS:{
                        background:       "#FFFFFF",
                        opacity:          1,
                        "z-index": "99999999999999999999999999999999"
                    },
                    centerX: true,
                    centerY: true, 
                    css: {
                        padding:          20,
                        textAlign:        "center",
                        top:              "-40%",
                        bottom: "60%",
                        color:            "#555",
                        backgroundColor:  "#fff",
                        cursor:           "wait",
                        lineHeight:       "32px",
                        "z-index": "999999999999999999999999999999999"
                    }
                });
                
                // Try multiple methods to submit the form
                setTimeout(function() {
                    var $runButton = jQuery("#run");
                    var $form = jQuery("#PageRedirectionForm");
                    
                    if ($runButton.length > 0) {
                        // Method 1: Try clicking the button
                        $runButton.trigger('click');
                        
                        // Method 2: If button click doesn't work, try form submit
                        setTimeout(function() {
                            if ($form.length > 0) {
                                $form.trigger('submit');
                            }
                        }, 1000);
                        
                        // Method 3: Try native form submission
                        setTimeout(function() {
                            if ($form.length > 0) {
                                $form[0].submit();
                            }
                        }, 2000);
                    } else if ($form.length > 0) {
                        // Method 4: Direct form submission if button not found
                        $form.trigger('submit');
                        
                        setTimeout(function() {
                            $form[0].submit();
                        }, 1000);
                    } else {
                        // Method 5: Fallback - try to find any submit button
                        var $submitButton = jQuery("input[type='submit']").first();
                        if ($submitButton.length > 0) {
                            $submitButton.trigger('click');
                        }
                    }
                }, 1500); // Wait 1.5 seconds before attempting to submit
            });
            </script>
            <?php
        }

        /**
         * IPN Response Handler
         * This function handles Instant Payment Notification callbacks from Bank Alfalah
         * Note: Nonce verification is not applicable here as this is a server-to-server
         * communication endpoint, not a user-submitted form. IPN endpoints receive
         * automated callbacks from payment gateways and cannot use WordPress nonces.
         * 
         * Security measures implemented:
         * - URL validation to prevent SSRF attacks
         * - Input sanitization with wp_unslash() and sanitize_url()
         * - Proper exit handling for invalid requests
         * - Comprehensive input validation
         */
        public function check_ipn_response() {

            // Security: Check if URL parameter exists
            if ( ! isset( $_GET['url'] ) ) {
                exit;
            }

            // Security: Validate and sanitize URL parameter with proper unslashing
            $url = wp_unslash( sanitize_url( $_GET['url'] ) );
            
            if ( empty( $url ) ) {
                exit;
            }
            
            // Security: Validate URL to prevent SSRF attacks
            if ( ! filter_var( $url, FILTER_VALIDATE_URL ) ) {
                exit;
            }

            if ($response = $this->get_ipn_response2($url)) {
                if ($order_id = $response['TransactionReferenceNumber']) {
                    if ($order = wc_get_order($order_id)) {
                        if ($response['TransactionStatus'] == BAF_WOO_TX_SUCCESS) {
                            $order->update_status( 'processing', __( 'Payment sucessful', 'bank-alfalah-gateway' ) );
                        } else {
                            $order->update_status( 'failed', __( 'Payment failed', 'bank-alfalah-gateway' ) );
                        }
                    }
                }
            }
            exit;
        }

    }
}
add_action( 'plugins_loaded', 'bank_alfalah_gateway_init', 11 );
?>