<?php ?>

	<!-- HTML for widget's option page in WordPress' admin panel i.e. Appearance -> Widgets -->
	<div class="ac-container">

		<p class="small">
			<?php _e('Do not forget to save your changes. Scroll all the way down in this panel for the <span class="red">[Save]</span> button.', 'fc-auto-loan-calculator'); ?>
		</p>

		<div class="ac-option">
			<label for="acautoloan-op_size">
				<?php _e('Widget\'s size (size limits adjustable below)?', 'fc-auto-loan-calculator'); ?>:
				<select name="acautoloan-op_size" id="acautoloan-op_size" class="widefat">
					<option value="tiny" <?php selected($options['op_size'], 'tiny'); ?>><?php _e('Tiny (max width = 180px)', 'fc-auto-loan-calculator'); ?></option>
					<option value="small" <?php selected($options['op_size'], 'small'); ?>><?php _e('Small (max width = 300px)', 'fc-auto-loan-calculator'); ?></option>
					<option value="medium" <?php selected($options['op_size'], 'medium'); ?>><?php _e('Medium (max width = 340px)', 'fc-auto-loan-calculator'); ?></option>
					<option value="large" <?php selected($options['op_size'], 'large'); ?>><?php _e('Large (max width = 440px)', 'fc-auto-loan-calculator'); ?></option>
				</select>
			</label>
		</div>

		<div class="ac-option">
			<label for="acautoloan-op_custom_style">
				<?php _e('Load custom style sheet?', 'fc-auto-loan-calculator'); ?>:
				<select name="acautoloan-op_custom_style" id="acautoloan-op_custom_style" class="widefat">
					<option value="No" <?php selected($options['op_custom_style'], 'No'); ?>><?php _e('No', 'fc-auto-loan-calculator'); ?></option>
					<option value="Yes" <?php selected($options['op_custom_style'], 'Yes'); ?>><?php _e('Yes', 'fc-auto-loan-calculator'); ?></option>
				</select>
			</label>
			<p class="ac-description">
				<?php _e('If "Yes" loads &lt;site&gt;\wp-content\plugins\ac-auto-loan-calculator-plus\css\accurate-calculators-custom.css. Entries in <b>accurate-calculators-custom.css</b> override the plugin\'s look. Editing the provided custom stylesheet is another way to modify the look of the calculator. For best performance include only the rules in the custom stylesheet you are overriding. BACKUP YOUR CUSTOMIZATIONS! You will need to manually replace them when (if) you upgrade the plugin.', 'fc-auto-loan-calculator'); ?>
			</p>
		</div>

		<div class="ac-option">
			<label for="acautoloan-op_currency">
				<?php _e('Set a default currency?', 'fc-auto-loan-calculator'); ?>:
				<select name="acautoloan-op_currency" id="acautoloan-op_currency" class="widefat">
					<option value="999" <?php selected($options['op_currency'], '999'); ?>><?php _e('Use visitor\'s browser\'s settings to set currency - do not override.', 'fc-auto-loan-calculator'); ?></option>
					<!-- Add other currency options here -->
					<option value="59" <?php selected($options['op_currency'], '59'); ?>><?php echo ('Albania&nbsp;&nbsp;&nbsp;&nbsp;(Lek)&nbsp;&nbsp;&nbsp;&nbsp;Lek12,345,678.99'); ?></option>
					<option value="90" <?php selected($options['op_currency'], '90'); ?>><?php echo ('Algeria&nbsp;&nbsp;&nbsp;&nbsp;(Algerian Dinar)&nbsp;&nbsp;&nbsp;&nbsp;DZD12,345,678.99'); ?></option>
					<option value="36" <?php selected($options['op_currency'], '36'); ?>><?php echo ('Argentina&nbsp;&nbsp;&nbsp;&nbsp;(Argentine Peso)&nbsp;&nbsp;&nbsp;&nbsp;$12.345.678,99'); ?></option>
					<option value="88" <?php selected($options['op_currency'], '88'); ?>><?php echo ('Armenia&nbsp;&nbsp;&nbsp;&nbsp;(Armenian Dram)&nbsp;&nbsp;&nbsp;&nbsp;AMD12,345,678.99'); ?></option>
					<option value="49" <?php selected($options['op_currency'], '49'); ?>><?php echo ('Australia&nbsp;&nbsp;&nbsp;&nbsp;(Australian Dollar)&nbsp;&nbsp;&nbsp;&nbsp;$12,345,678.99'); ?></option>
					<option value="43" <?php selected($options['op_currency'], '43'); ?>><?php echo ('Austria&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;€12.345.678,99'); ?></option>
					<option value="84" <?php selected($options['op_currency'], '84'); ?>><?php echo ('Azerbaijan&nbsp;&nbsp;&nbsp;&nbsp;(Manat)&nbsp;&nbsp;&nbsp;&nbsp;₼12,345,678.99'); ?></option>
					<option value="89" <?php selected($options['op_currency'], '89'); ?>><?php echo ('Bahrain&nbsp;&nbsp;&nbsp;&nbsp;(Bahraini Dinar)&nbsp;&nbsp;&nbsp;&nbsp;BHD12,345,678.994'); ?></option>
					<option value="54" <?php selected($options['op_currency'], '54'); ?>><?php echo ('Belarus&nbsp;&nbsp;&nbsp;&nbsp;(Ruble)&nbsp;&nbsp;&nbsp;&nbsp;Br12,345,678.99'); ?></option>
					<option value="18" <?php selected($options['op_currency'], '18'); ?>><?php echo ('Belgium&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;12 345 678,99€'); ?></option>
					<option value="42" <?php selected($options['op_currency'], '42'); ?>><?php echo ('Belgium&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;€12.345.678,99'); ?></option>
					<option value="53" <?php selected($options['op_currency'], '53'); ?>><?php echo ('Belize&nbsp;&nbsp;&nbsp;&nbsp;(Belize Dollar)&nbsp;&nbsp;&nbsp;&nbsp;BZ$12,345,678.99'); ?></option>
					<option value="38" <?php selected($options['op_currency'], '38'); ?>><?php echo ('Bolivia&nbsp;&nbsp;&nbsp;&nbsp;(Boliviano)&nbsp;&nbsp;&nbsp;&nbsp;$b12.345.678,99'); ?></option>
					<option value="28" <?php selected($options['op_currency'], '28'); ?>><?php echo ('Bosnia/Herzegovina&nbsp;&nbsp;&nbsp;&nbsp;(Mark)&nbsp;&nbsp;&nbsp;&nbsp;12.345.678,99KM'); ?></option>
					<option value="40" <?php selected($options['op_currency'], '40'); ?>><?php echo ('Brazil&nbsp;&nbsp;&nbsp;&nbsp;(Brazilian Real)&nbsp;&nbsp;&nbsp;&nbsp;R$12.345.678,99'); ?></option>
					<option value="49" <?php selected($options['op_currency'], '49'); ?>><?php echo ('Brunei&nbsp;&nbsp;&nbsp;&nbsp;(Brunei Dollar)&nbsp;&nbsp;&nbsp;&nbsp;$12,345,678.99'); ?></option>
					<option value="27" <?php selected($options['op_currency'], '27'); ?>><?php echo ('Bulgaria&nbsp;&nbsp;&nbsp;&nbsp;(Bulgarian Lev)&nbsp;&nbsp;&nbsp;&nbsp;12345678,99лв'); ?></option>
					<option value="50" <?php selected($options['op_currency'], '50'); ?>><?php echo ('Canada&nbsp;&nbsp;&nbsp;&nbsp;(Canadian Dollar)&nbsp;&nbsp;&nbsp;&nbsp;$12,345,678.99'); ?></option>
					<option value="13" <?php selected($options['op_currency'], '13'); ?>><?php echo ('Canada&nbsp;&nbsp;&nbsp;&nbsp;(Canadian Dollar)&nbsp;&nbsp;&nbsp;&nbsp;12 345 678,99$'); ?></option>
					<option value="35" <?php selected($options['op_currency'], '35'); ?>><?php echo ('Chile&nbsp;&nbsp;&nbsp;&nbsp;(Chilean Peso)&nbsp;&nbsp;&nbsp;&nbsp;$12.345.679'); ?></option>
					<option value="73" <?php selected($options['op_currency'], '73'); ?>><?php echo ('China&nbsp;&nbsp;&nbsp;&nbsp;(Yuan Renminbi)&nbsp;&nbsp;&nbsp;&nbsp;¥12,345,678.99'); ?></option>
					<option value="36" <?php selected($options['op_currency'], '36'); ?>><?php echo ('Colombia&nbsp;&nbsp;&nbsp;&nbsp;(Colombian Peso)&nbsp;&nbsp;&nbsp;&nbsp;$12.345.678,99'); ?></option>
					<option value="26" <?php selected($options['op_currency'], '26'); ?>><?php echo ('Costa Rica&nbsp;&nbsp;&nbsp;&nbsp;(Colon)&nbsp;&nbsp;&nbsp;&nbsp;₡12 345 678,99'); ?></option>
					<option value="29" <?php selected($options['op_currency'], '29'); ?>><?php echo ('Croatia&nbsp;&nbsp;&nbsp;&nbsp;(Kuna)&nbsp;&nbsp;&nbsp;&nbsp;12.345.678,99kn'); ?></option>
					<option value="15" <?php selected($options['op_currency'], '15'); ?>><?php echo ('Czechia&nbsp;&nbsp;&nbsp;&nbsp;(Czech Koruna)&nbsp;&nbsp;&nbsp;&nbsp;12 345 678,99Kč'); ?></option>
					<option value="30" <?php selected($options['op_currency'], '30'); ?>><?php echo ('Denmark&nbsp;&nbsp;&nbsp;&nbsp;(Danish Krone)&nbsp;&nbsp;&nbsp;&nbsp;12.345.678,99kr'); ?></option>
					<option value="63" <?php selected($options['op_currency'], '63'); ?>><?php echo ('Dominican Republic&nbsp;&nbsp;&nbsp;&nbsp;(DR Peso)&nbsp;&nbsp;&nbsp;&nbsp;RD$1,234.99'); ?></option>
					<option value="36" <?php selected($options['op_currency'], '36'); ?>><?php echo ('Ecuador&nbsp;&nbsp;&nbsp;&nbsp;(US Dollar)&nbsp;&nbsp;&nbsp;&nbsp;$12.345.678,99'); ?></option>
					<option value="70" <?php selected($options['op_currency'], '70'); ?>><?php echo ('Egypt&nbsp;&nbsp;&nbsp;&nbsp;(Egyptian Pound)&nbsp;&nbsp;&nbsp;&nbsp;£12,345,678.99'); ?></option>
					<option value="49" <?php selected($options['op_currency'], '49'); ?>><?php echo ('El Salvador&nbsp;&nbsp;&nbsp;&nbsp;(El Salvador Colon)&nbsp;&nbsp;&nbsp;&nbsp;$12,345,678.99'); ?></option>
					<option value="20" <?php selected($options['op_currency'], '20'); ?>><?php echo ('Estonia&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;12 345 678,99€'); ?></option>
					<option value="68" <?php selected($options['op_currency'], '68'); ?>><?php echo ('Faroe Islands&nbsp;&nbsp;&nbsp;&nbsp;(Danish Krone)&nbsp;&nbsp;&nbsp;&nbsp;kr12,345,678.99'); ?></option>
					<option value="20" <?php selected($options['op_currency'], '20'); ?>><?php echo ('Finland&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;12 345 678,99€'); ?></option>
					<option value="18" <?php selected($options['op_currency'], '18'); ?>><?php echo ('France&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;12 345 678,99€'); ?></option>
					<option value="91" <?php selected($options['op_currency'], '91'); ?>><?php echo ('Georgia&nbsp;&nbsp;&nbsp;&nbsp;(Lari)&nbsp;&nbsp;&nbsp;&nbsp;GEL12,345,678.99'); ?></option>
					<option value="34" <?php selected($options['op_currency'], '34'); ?>><?php echo ('Germany&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;12.345.678,99€'); ?></option>
					<option value="33" <?php selected($options['op_currency'], '33'); ?>><?php echo ('Greece&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;12.345.678,99€'); ?></option>
					<option value="61" <?php selected($options['op_currency'], '61'); ?>><?php echo ('Guatemala&nbsp;&nbsp;&nbsp;&nbsp;(Quetzal)&nbsp;&nbsp;&nbsp;&nbsp;Q12,345,678.99'); ?></option>
					<option value="58" <?php selected($options['op_currency'], '58'); ?>><?php echo ('Honduras&nbsp;&nbsp;&nbsp;&nbsp;(Lempira)&nbsp;&nbsp;&nbsp;&nbsp;L12,345,678.99'); ?></option>
					<option value="56" <?php selected($options['op_currency'], '56'); ?>><?php echo ('Hong Kong&nbsp;&nbsp;&nbsp;&nbsp;(HK Dollar)&nbsp;&nbsp;&nbsp;&nbsp;HK$12,345,678.99'); ?></option>
					<option value="14" <?php selected($options['op_currency'], '14'); ?>><?php echo ('Hungary&nbsp;&nbsp;&nbsp;&nbsp;(Forint)&nbsp;&nbsp;&nbsp;&nbsp;12 345 678,99Ft'); ?></option>
					<option value="67" <?php selected($options['op_currency'], '67'); ?>><?php echo ('Iceland&nbsp;&nbsp;&nbsp;&nbsp;(Iceland Krona)&nbsp;&nbsp;&nbsp;&nbsp;kr12,345,679'); ?></option>
					<option value="83" <?php selected($options['op_currency'], '83'); ?>><?php echo ('India&nbsp;&nbsp;&nbsp;&nbsp;(Indian Rupee)&nbsp;&nbsp;&nbsp;&nbsp;₹12,345,678.99'); ?></option>
					<option value="41" <?php selected($options['op_currency'], '41'); ?>><?php echo ('Indonesia&nbsp;&nbsp;&nbsp;&nbsp;(Rupiah)&nbsp;&nbsp;&nbsp;&nbsp;Rp12.345.678,99'); ?></option>
					<option value="85" <?php selected($options['op_currency'], '85'); ?>><?php echo ('Iran&nbsp;&nbsp;&nbsp;&nbsp;(Iranian Rial)&nbsp;&nbsp;&nbsp;&nbsp;﷼12,345,678.99'); ?></option>
					<option value="92" <?php selected($options['op_currency'], '92'); ?>><?php echo ('Iraq&nbsp;&nbsp;&nbsp;&nbsp;(Iraqi Dinar)&nbsp;&nbsp;&nbsp;&nbsp;IQD12,345,678.994'); ?></option>
					<option value="80" <?php selected($options['op_currency'], '80'); ?>><?php echo ('Ireland&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;€12,345,678.99'); ?></option>
					<option value="78" <?php selected($options['op_currency'], '78'); ?>><?php echo ('Israel&nbsp;&nbsp;&nbsp;&nbsp;(Sheqel)&nbsp;&nbsp;&nbsp;&nbsp;₪12,345,678.99'); ?></option>
					<option value="33" <?php selected($options['op_currency'], '33'); ?>><?php echo ('Italy&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;12.345.678,99€'); ?></option>
					<option value="57" <?php selected($options['op_currency'], '57'); ?>><?php echo ('Jamaica&nbsp;&nbsp;&nbsp;&nbsp;(Jamaican Dollar)&nbsp;&nbsp;&nbsp;&nbsp;J$12,345,678.99'); ?></option>
					<option value="72" <?php selected($options['op_currency'], '72'); ?>><?php echo ('Japan&nbsp;&nbsp;&nbsp;&nbsp;(Yen)&nbsp;&nbsp;&nbsp;&nbsp;¥12,345,679'); ?></option>
					<option value="93" <?php selected($options['op_currency'], '93'); ?>><?php echo ('Jordan&nbsp;&nbsp;&nbsp;&nbsp;(Jordanian Dinar)&nbsp;&nbsp;&nbsp;&nbsp;JOD12,345,678.994'); ?></option>
					<option value="74" <?php selected($options['op_currency'], '74'); ?>><?php echo ('Kazakhstan&nbsp;&nbsp;&nbsp;&nbsp;(Tenge)&nbsp;&nbsp;&nbsp;&nbsp;лв12,345,678.99'); ?></option>
					<option value="94" <?php selected($options['op_currency'], '94'); ?>><?php echo ('Kenya&nbsp;&nbsp;&nbsp;&nbsp;(Kenyan Shilling)&nbsp;&nbsp;&nbsp;&nbsp;KES12,345,678.99'); ?></option>
					<option value="77" <?php selected($options['op_currency'], '77'); ?>><?php echo ('Korea (South)&nbsp;&nbsp;&nbsp;&nbsp;(Won)&nbsp;&nbsp;&nbsp;&nbsp;₩12,345,679'); ?></option>
					<option value="95" <?php selected($options['op_currency'], '95'); ?>><?php echo ('Kuwait&nbsp;&nbsp;&nbsp;&nbsp;(Kuwaiti Dinar)&nbsp;&nbsp;&nbsp;&nbsp;KWD12,345,678.994'); ?></option>
					<option value="74" <?php selected($options['op_currency'], '74'); ?>><?php echo ('Kyrgyzstan&nbsp;&nbsp;&nbsp;&nbsp;(Som)&nbsp;&nbsp;&nbsp;&nbsp;лв12,345,678.99'); ?></option>
					<option value="21" <?php selected($options['op_currency'], '21'); ?>><?php echo ('Latvia&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;12 345 678,99€'); ?></option>
					<option value="70" <?php selected($options['op_currency'], '70'); ?>><?php echo ('Lebanon&nbsp;&nbsp;&nbsp;&nbsp;(Lebanese Pound)&nbsp;&nbsp;&nbsp;&nbsp;£12,345,678.99'); ?></option>
					<option value="96" <?php selected($options['op_currency'], '96'); ?>><?php echo ('Libya&nbsp;&nbsp;&nbsp;&nbsp;(Libyan Dinar)&nbsp;&nbsp;&nbsp;&nbsp;LYD12,345,678.994'); ?></option>
					<option value="103" <?php selected($options['op_currency'], '103'); ?>><?php echo ('Liechtenstein&nbsp;&nbsp;&nbsp;&nbsp;(Swiss Franc)&nbsp;&nbsp;&nbsp;&nbsp;CHF12’345’678.99'); ?></option>
					<option value="19" <?php selected($options['op_currency'], '19'); ?>><?php echo ('Lithuania&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;12 345 678,99€'); ?></option>
					<option value="34" <?php selected($options['op_currency'], '34'); ?>><?php echo ('Luxembourg&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;12.345.678,99€'); ?></option>
					<option value="33" <?php selected($options['op_currency'], '33'); ?>><?php echo ('Luxembourg&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;12.345.678,99€'); ?></option>
					<option value="98" <?php selected($options['op_currency'], '98'); ?>><?php echo ('Macao&nbsp;&nbsp;&nbsp;&nbsp;(Pataca)&nbsp;&nbsp;&nbsp;&nbsp;MOP12,345,678.99'); ?></option>
					<option value="64" <?php selected($options['op_currency'], '64'); ?>><?php echo ('Malaysia&nbsp;&nbsp;&nbsp;&nbsp;(Ringgit)&nbsp;&nbsp;&nbsp;&nbsp;RM12,345,678.99'); ?></option>
					<option value="99" <?php selected($options['op_currency'], '99'); ?>><?php echo ('Maldives&nbsp;&nbsp;&nbsp;&nbsp;(Rufiyaa)&nbsp;&nbsp;&nbsp;&nbsp;MVR12,345,678.99'); ?></option>
					<option value="79" <?php selected($options['op_currency'], '79'); ?>><?php echo ('Malta&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;€12,345,678.99'); ?></option>
					<option value="49" <?php selected($options['op_currency'], '49'); ?>><?php echo ('Mexico&nbsp;&nbsp;&nbsp;&nbsp;(Mexican Peso)&nbsp;&nbsp;&nbsp;&nbsp;$12,345,678.99'); ?></option>
					<option value="18" <?php selected($options['op_currency'], '18'); ?>><?php echo ('Monaco&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;12 345 678,99€'); ?></option>
					<option value="81" <?php selected($options['op_currency'], '81'); ?>><?php echo ('Mongolia&nbsp;&nbsp;&nbsp;&nbsp;(Tugrik)&nbsp;&nbsp;&nbsp;&nbsp;₮12,345,678.99'); ?></option>
					<option value="97" <?php selected($options['op_currency'], '97'); ?>><?php echo ('Morocco&nbsp;&nbsp;&nbsp;&nbsp;(Dirham)&nbsp;&nbsp;&nbsp;&nbsp;MAD12,345,678.99'); ?></option>
					<option value="44" <?php selected($options['op_currency'], '44'); ?>><?php echo ('Netherlands&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;€12.345.678,99'); ?></option>
					<option value="49" <?php selected($options['op_currency'], '49'); ?>><?php echo ('New Zealand&nbsp;&nbsp;&nbsp;&nbsp;(NZ Dollar)&nbsp;&nbsp;&nbsp;&nbsp;$12,345,678.99'); ?></option>
					<option value="55" <?php selected($options['op_currency'], '55'); ?>><?php echo ('Nicaragua&nbsp;&nbsp;&nbsp;&nbsp;(Cordoba Oro)&nbsp;&nbsp;&nbsp;&nbsp;C$12,345,678.99'); ?></option>
					<option value="104" <?php selected($options['op_currency'], '104'); ?>><?php echo ('Nigeria&nbsp;&nbsp;&nbsp;&nbsp;(Naira)&nbsp;&nbsp;&nbsp;&nbsp;₦12,345,678.99'); ?></option>
					<option value="25" <?php selected($options['op_currency'], '25'); ?>><?php echo ('Norway&nbsp;&nbsp;&nbsp;&nbsp;(Norwegian Krone)&nbsp;&nbsp;&nbsp;&nbsp;kr12 345 678,99'); ?></option>
					<option value="68" <?php selected($options['op_currency'], '68'); ?>><?php echo ('Norway&nbsp;&nbsp;&nbsp;&nbsp;(Norwegian Krone)&nbsp;&nbsp;&nbsp;&nbsp;kr12,345,678.99'); ?></option>
					<option value="86" <?php selected($options['op_currency'], '86'); ?>><?php echo ('Oman&nbsp;&nbsp;&nbsp;&nbsp;(Rial Omani)&nbsp;&nbsp;&nbsp;&nbsp;﷼12,345,678.994'); ?></option>
					<option value="76" <?php selected($options['op_currency'], '76'); ?>><?php echo ('Pakistan&nbsp;&nbsp;&nbsp;&nbsp;(Pakistan Rupee)&nbsp;&nbsp;&nbsp;&nbsp;₨12,345,678.99'); ?></option>
					<option value="52" <?php selected($options['op_currency'], '52'); ?>><?php echo ('Panama&nbsp;&nbsp;&nbsp;&nbsp;(Balboa)&nbsp;&nbsp;&nbsp;&nbsp;B/.12,345,678.99'); ?></option>
					<option value="39" <?php selected($options['op_currency'], '39'); ?>><?php echo ('Paraguay&nbsp;&nbsp;&nbsp;&nbsp;(Guarani)&nbsp;&nbsp;&nbsp;&nbsp;Gs12.345.679'); ?></option>
					<option value="65" <?php selected($options['op_currency'], '65'); ?>><?php echo ('Peru&nbsp;&nbsp;&nbsp;&nbsp;(Sol)&nbsp;&nbsp;&nbsp;&nbsp;S/.12,345,678.99'); ?></option>
					<option value="82" <?php selected($options['op_currency'], '82'); ?>><?php echo ('Philippines&nbsp;&nbsp;&nbsp;&nbsp;(Philippine Peso)&nbsp;&nbsp;&nbsp;&nbsp;₱12,345,678.99'); ?></option>
					<option value="17" <?php selected($options['op_currency'], '17'); ?>><?php echo ('Poland&nbsp;&nbsp;&nbsp;&nbsp;(Zloty)&nbsp;&nbsp;&nbsp;&nbsp;12 345 678,99zł'); ?></option>
					<option value="18" <?php selected($options['op_currency'], '18'); ?>><?php echo ('Portugal&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;12 345 678,99€'); ?></option>
					<option value="85" <?php selected($options['op_currency'], '85'); ?>><?php echo ('Qatar&nbsp;&nbsp;&nbsp;&nbsp;(Qatari Rial)&nbsp;&nbsp;&nbsp;&nbsp;﷼12,345,678.99'); ?></option>
					<option value="31" <?php selected($options['op_currency'], '31'); ?>><?php echo ('Romania&nbsp;&nbsp;&nbsp;&nbsp;(Romanian Leu)&nbsp;&nbsp;&nbsp;&nbsp;12.345.678,99lei'); ?></option>
					<option value="23" <?php selected($options['op_currency'], '23'); ?>><?php echo ('Russian Federation&nbsp;&nbsp;&nbsp;&nbsp;(Ruble)&nbsp;&nbsp;&nbsp;&nbsp;12 345 678,99₽'); ?></option>
					<option value="85" <?php selected($options['op_currency'], '85'); ?>><?php echo ('Saudi Arabia&nbsp;&nbsp;&nbsp;&nbsp;(Saudi Riyal)&nbsp;&nbsp;&nbsp;&nbsp;﷼12,345,678.99'); ?></option>
					<option value="51" <?php selected($options['op_currency'], '51'); ?>><?php echo ('Singapore&nbsp;&nbsp;&nbsp;&nbsp;(Singapore Dollar)&nbsp;&nbsp;&nbsp;&nbsp;$12,345,678.99'); ?></option>
					<option value="20" <?php selected($options['op_currency'], '20'); ?>><?php echo ('Slovakia&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;12 345 678,99€'); ?></option>
					<option value="34" <?php selected($options['op_currency'], '34'); ?>><?php echo ('Slovenia&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;12.345.678,99€'); ?></option>
					<option value="62" <?php selected($options['op_currency'], '62'); ?>><?php echo ('South Africa&nbsp;&nbsp;&nbsp;&nbsp;(Rand)&nbsp;&nbsp;&nbsp;&nbsp;R12,345,678.99'); ?></option>
					<option value="62" <?php selected($options['op_currency'], '62'); ?>><?php echo ('South Africa&nbsp;&nbsp;&nbsp;&nbsp;(Rand)&nbsp;&nbsp;&nbsp;&nbsp;R12 345 678,99'); ?></option>
					<option value="33" <?php selected($options['op_currency'], '33'); ?>><?php echo ('Spain&nbsp;&nbsp;&nbsp;&nbsp;(Euro)&nbsp;&nbsp;&nbsp;&nbsp;12.345.678,99€'); ?></option>
					<option value="16" <?php selected($options['op_currency'], '16'); ?>><?php echo ('Sweden&nbsp;&nbsp;&nbsp;&nbsp;(Swedish Krona)&nbsp;&nbsp;&nbsp;&nbsp;12 345 678,99kr'); ?></option>
					<option value="103" <?php selected($options['op_currency'], '103'); ?>><?php echo ('Switzerland&nbsp;&nbsp;&nbsp;&nbsp;(Swiss Franc)&nbsp;&nbsp;&nbsp;&nbsp;CHF12’345’678.99'); ?></option>
					<option value="47" <?php selected($options['op_currency'], '47'); ?>><?php echo ('Switzerland&nbsp;&nbsp;&nbsp;&nbsp;(Swiss Franc)&nbsp;&nbsp;&nbsp;&nbsp;12 345 678.99CHF'); ?></option>
					<option value="102" <?php selected($options['op_currency'], '102'); ?>><?php echo ('Switzerland&nbsp;&nbsp;&nbsp;&nbsp;(Swiss Franc)&nbsp;&nbsp;&nbsp;&nbsp;CHF12’345’678.99'); ?></option>
					<option value="" <?php selected($options['op_currency'], ''); ?>><?php echo ('Syrian Arab Republic&nbsp;&nbsp;&nbsp;&nbsp;(SYP)&nbsp;&nbsp;&nbsp;&nbsp;SYP 12,345,679'); ?></option>
					<option value="60" <?php selected($options['op_currency'], '60'); ?>><?php echo ('Taiwan&nbsp;&nbsp;&nbsp;&nbsp;(Taiwan Dollar)&nbsp;&nbsp;&nbsp;&nbsp;NT$12,345,678.99'); ?></option>
					<option value="75" <?php selected($options['op_currency'], '75'); ?>><?php echo ('Thailand&nbsp;&nbsp;&nbsp;&nbsp;(Baht)&nbsp;&nbsp;&nbsp;&nbsp;฿12,345,678.99'); ?></option>
					<option value="66" <?php selected($options['op_currency'], '66'); ?>><?php echo ('Trinidad & Tobago&nbsp;&nbsp;&nbsp;&nbsp;(T/T Dollar)&nbsp;&nbsp;&nbsp;&nbsp;TT$1,234.99'); ?></option>
					<option value="100" <?php selected($options['op_currency'], '100'); ?>><?php echo ('Tunisia&nbsp;&nbsp;&nbsp;&nbsp;(Tunisian Dinar)&nbsp;&nbsp;&nbsp;&nbsp;TND12,345,678.994'); ?></option>
					<option value="45" <?php selected($options['op_currency'], '45'); ?>><?php echo ('Turkey&nbsp;&nbsp;&nbsp;&nbsp;(Turkish Lira)&nbsp;&nbsp;&nbsp;&nbsp;₺12.345.678,99'); ?></option>
					<option value="22" <?php selected($options['op_currency'], '22'); ?>><?php echo ('Ukraine&nbsp;&nbsp;&nbsp;&nbsp;(Hryvnia)&nbsp;&nbsp;&nbsp;&nbsp;12 345 678,99₴'); ?></option>
					<option value="87" <?php selected($options['op_currency'], '87'); ?>><?php echo ('United Arab Emirates&nbsp;&nbsp;&nbsp;&nbsp;(UAE Dirham)&nbsp;&nbsp;&nbsp;&nbsp;AED12,345,678.99'); ?></option>
					<option value="71" <?php selected($options['op_currency'], '71'); ?>><?php echo ('United Kingdom&nbsp;&nbsp;&nbsp;&nbsp;(GBP)&nbsp;&nbsp;&nbsp;&nbsp;£12,345,678.99'); ?></option>
					<option value="48" <?php selected($options['op_currency'], '48'); ?>><?php echo ('United States&nbsp;&nbsp;&nbsp;&nbsp;(US Dollar)&nbsp;&nbsp;&nbsp;&nbsp;$12,345,678.99'); ?></option>
					<option value="37" <?php selected($options['op_currency'], '37'); ?>><?php echo ('Uruguay&nbsp;&nbsp;&nbsp;&nbsp;(Peso Uruguayo)&nbsp;&nbsp;&nbsp;&nbsp;$U12.345.678,99'); ?></option>
					<option value="74" <?php selected($options['op_currency'], '74'); ?>><?php echo ('Uzbekistan&nbsp;&nbsp;&nbsp;&nbsp;(Uzbekistan Sum)&nbsp;&nbsp;&nbsp;&nbsp;лв12,345,678.99'); ?></option>
					<option value="46" <?php selected($options['op_currency'], '46'); ?>><?php echo ('Venezuela&nbsp;&nbsp;&nbsp;&nbsp;(Bolívar Soberano)&nbsp;&nbsp;&nbsp;&nbsp;VES12.345.678,99'); ?></option>
					<option value="32" <?php selected($options['op_currency'], '32'); ?>><?php echo ('Viet Nam&nbsp;&nbsp;&nbsp;&nbsp;(Dong)&nbsp;&nbsp;&nbsp;&nbsp;12.345.679₫'); ?></option>
					<option value="85" <?php selected($options['op_currency'], '85'); ?>><?php echo ('Yemen&nbsp;&nbsp;&nbsp;&nbsp;(Yemeni Rial)&nbsp;&nbsp;&nbsp;&nbsp;﷼12,345,678.99'); ?></option>
					<option value="101" <?php selected($options['op_currency'], '101'); ?>><?php echo ('Zimbabwe&nbsp;&nbsp;&nbsp;&nbsp;(ZWL)&nbsp;&nbsp;&nbsp;&nbsp;ZWL12,345,678.99'); ?></option>
				</select>
			</label>
		</div>

		<div class="ac-option">
			<label for="acautoloan-op_date_mask">
				<?php _e('Set a date format convention?', 'fc-auto-loan-calculator'); ?>:
				<select name="acautoloan-op_date_mask" id="acautoloan-op_date_mask" class="widefat">
					<option value="999" <?php selected($options['op_date_mask'], '999'); ?>><?php _e('Use visitor\'s browser\'s settings to set date format - do not override.', 'fc-auto-loan-calculator'); ?></option>
					<!-- Add other date format options here -->
					<option value="0" <?php selected($options['op_date_mask'], '0'); ?>><?php echo ('MM/DD/YYYY'); ?></option>
					<option value="1" <?php selected($options['op_date_mask'], '1'); ?>><?php echo ('DD/MM/YYYY'); ?></option>
					<option value="2" <?php selected($options['op_date_mask'], '2'); ?>><?php echo ('YYYY-MM-DD'); ?></option>
					<option value="3" <?php selected($options['op_date_mask'], '3'); ?>><?php echo ('DD.MM.YYYY'); ?></option>
					<option value="4" <?php selected($options['op_date_mask'], '4'); ?>><?php echo ('DD-MM-YYYY'); ?></option>
					<option value="5" <?php selected($options['op_date_mask'], '5'); ?>><?php echo ('YYYY.MM.DD'); ?></option>
					<option value="6" <?php selected($options['op_date_mask'], '6'); ?>><?php echo ('YYYY/MM/DD'); ?></option>
				</select>
			</label>
			<p class="ac-description">
				<?php _e('When a user first visits your site, the plugin will use the browser\'s international conventions to set the currency and date format. If you wish, you may override the plugin and set a default currency and date format. The user will still have the ability to override either setting if you do not hide the &quot;international conventions&quot; below.', 'fc-auto-loan-calculator'); ?>
			</p>
		</div>

		<p class="small">
			<?php _e('<strong>Note:</strong> Your visitors may select a date format and currency by clicking on <span class="red">$ : MM/DD/YYYY</span> in the calculator\'s lower right corner if you do not set "Hide international conventions" to "yes".', 'fc-auto-loan-calculator'); ?>
		</p>

		<hr>

		<!-- 2 column -->
		<div class="ac-grid">
			<div class="ac-grid__item">
				<label for="acautoloan-op_hide_resize">
					<?php _e('Hide the resize buttons?', 'fc-auto-loan-calculator'); ?>:
					<select name="acautoloan-op_hide_resize" id="acautoloan-op_hide_resize" class="widefat">
						<option value="No" <?php selected($options['op_hide_resize'], 'No'); ?>><?php _e('No', 'fc-auto-loan-calculator'); ?></option>
						<option value="Yes" <?php selected($options['op_hide_resize'], 'Yes'); ?>><?php _e('Yes', 'fc-auto-loan-calculator'); ?></option>
					</select>
				</label>
			</div>
			<div class="ac-grid__item">
				<label for="acautoloan-op_hide_intl_conventions">
					<?php _e('Hide international conventions?', 'fc-auto-loan-calculator'); ?>:
					<select name="acautoloan-op_hide_intl_conventions" id="acautoloan-op_hide_intl_conventions" class="widefat">
						<option value="No" <?php selected($options['op_hide_intl_conventions'], 'No'); ?>><?php _e('No', 'fc-auto-loan-calculator'); ?></option>
						<option value="Yes" <?php selected($options['op_hide_intl_conventions'], 'Yes'); ?>><?php _e('Yes', 'fc-auto-loan-calculator'); ?></option>
					</select>
				</label>
			</div>
		</div>
		<div class="ac-grid">
			<div class="ac-grid__item">
				<label for="acautoloan-op_hide_payment_method">
					<?php _e('Hide the Payment Method?', 'fc-auto-loan-calculator'); ?>:
					<select name="acautoloan-op_hide_payment_method" id="acautoloan-op_hide_payment_method" class="widefat">
						<option value="No" <?php selected($options['op_hide_payment_method'], 'No'); ?>><?php _e('No', 'fc-auto-loan-calculator'); ?></option>
						<option value="Yes" <?php selected($options['op_hide_payment_method'], 'Yes'); ?>><?php _e('Yes', 'fc-auto-loan-calculator'); ?></option>
					</select>
				</label>
			</div>
			<div class="ac-grid__item">
				<label for="acautoloan-op_add_link">
					<?php _e('Link to', 'fc-auto-loan-calculator'); ?>&nbsp;AccurateCalculators.com?:
					<select name="acautoloan-op_add_link" id="acautoloan-op_add_link" class="widefat">
						<option value="No" <?php selected($options['op_add_link'], 'No'); ?>><?php _e('No', 'fc-auto-loan-calculator'); ?></option>
						<option value="Yes" <?php selected($options['op_add_link'], 'Yes'); ?>><?php _e('Yes', 'fc-auto-loan-calculator'); ?></option>
					</select>
				</label>
			</div>
		</div>

		<!-- end 2 column -->

		<p class="ac-description">
			<?php _e('If "Link to AccurateCalculators.com" is set to "Yes", one very discreet follow link will be inserted in the calculator. If you allow the link, you may rebrand the calculator with your name. Resetting this option to "No" at any time will remove the links. See FAQ\'s in readme file for details.', 'fc-auto-loan-calculator'); ?>
		</p>

		<div class="ac-option">
			<label for="acautoloan-op_brand_name">
				<?php _e('Add Your Brand Name', 'fc-auto-loan-calculator'); ?>:
				<input id="acautoloan-op_brand_name" name="acautoloan-op_brand_name" type="text" value="<?php echo $brand_name; ?>" />
			</label>
			<p class="ac-description">
				<?php _e('You may brand this widget with your brand. <b>Example: "Abe\'s Best"</b> will be preappended to "Loan Calculator". For this to work, the above "Link to" option must be set to "Yes".', 'fc-auto-loan-calculator'); ?>
			</p>
		</div>

		<!-- 2 column -->

		<hr>

		<div class="ac-grid">
			<div class="ac-grid__item">
				<label for="acautoloan-op_price">
					<?php _e('Default price', 'fc-auto-loan-calculator'); ?>:
					<input id="acautoloan-op_price" name="acautoloan-op_price" type="text" value="<?php echo $price; ?>" />
				</label>
			</div>
			<div class="ac-grid__item">
				<label for="acautoloan-op_dwn_pmt">
					<?php _e('Default down payment', 'fc-auto-loan-calculator'); ?>:
					<input id="acautoloan-op_dwn_pmt" name="acautoloan-op_dwn_pmt" type="text" value="<?php echo $dwn_pmt; ?>" />
				</label>
			</div>

			<div class="ac-grid__item">
				<label for="acautoloan-op_loan_amt">
					<?php _e('Default loan amount', 'fc-auto-loan-calculator'); ?>:
					<input id="acautoloan-op_loan_amt" name="acautoloan-op_loan_amt" type="text" value="<?php echo $loan_amt; ?>" />
				</label>
			</div>
			<div class="ac-grid__item">
				<label for="acautoloan-op_n_months">
					<?php _e('Default number of months', 'fc-auto-loan-calculator'); ?>:
					<input id="acautoloan-op_n_months" name="acautoloan-op_n_months" type="text" value="<?php echo $n_months; ?>" />
				</label>
			</div>

			<div class="ac-grid__item">
				<label for="acautoloan-op_rate">
					<?php _e('Default interest rate', 'fc-auto-loan-calculator'); ?>:
					<input id="acautoloan-op_rate" name="acautoloan-op_rate" type="text" value="<?php echo $rate; ?>" />
				</label>
			</div>
			<div class="ac-grid__item text__item">
				<span class="ac-note">
					<?php _e('Enter only digits.<br>No currency or formatting.', 'fc-auto-loan-calculator'); ?>
				</span>
			</div>
		</div>

		<hr>

		<!-- New Options -->

		<p class="ac-note">
			<?php _e('Style options.', 'fc-auto-loan-calculator'); ?>
			<br>
			<span class="small"><?php _e('(Defaults in parentheses. "hex", "rgb", or "rgba" values accepted for colors.)', 'fc-auto-loan-calculator'); ?></span>
		</p>

		<!-- [KT] 08/21/2024 - new options -->
		<div class="ac-grid">

			<div class="ac-grid__item">
				<label for="acautoloan-op_theme_base_font_size">
					<?php _e('op_theme_base_font_size', 'fc-auto-loan-calculator'); ?> (16px):
					<input id="acautoloan-op_theme_base_font_size" name="acautoloan-op_theme_base_font_size" type="text" value="<?php echo esc_attr($options['op_theme_base_font_size']); ?>" />
				</label>
			</div>

			<div class="ac-grid__item">
				<label for="acautoloan-op_theme_primary_color">
					<?php _e('op_theme_primary_color', 'fc-auto-loan-calculator'); ?> (#28a745):
					<input id="acautoloan-op_theme_primary_color" name="acautoloan-op_theme_primary_color" type="text" value="<?php echo esc_attr($options['op_theme_primary_color']); ?>" />
				</label>
			</div>

			<div class="ac-grid__item">
				<label for="acautoloan-op_theme_primary_color_hover">
					<?php _e('op_theme_primary_color_hover', 'fc-auto-loan-calculator'); ?>&nbsp(#218838):
					<input id="acautoloan-op_theme_primary_color_hover" name="acautoloan-op_theme_primary_color_hover" type="text" value="<?php echo esc_attr($options['op_theme_primary_color_hover']); ?>" />
				</label>
			</div>

			<div class="ac-grid__item">
				<label for="acautoloan-op_theme_primary_color_text">
					<?php _e('op_theme_primary_color_text', 'fc-auto-loan-calculator'); ?> (#fff):
					<input id="acautoloan-op_theme_primary_color_text" name="acautoloan-op_theme_primary_color_text" type="text" value="<?php echo esc_attr($options['op_theme_primary_color_text']); ?>" />
				</label>
			</div>

			<div class="ac-grid__item ac-grid__item--span-2">
				<label for="acautoloan-op_theme_primary_color_light">
					<?php _e('op_theme_primary_color_light', 'fc-auto-loan-calculator'); ?> (#30c853):
					<input id="acautoloan-op_theme_primary_color_light" name="acautoloan-op_theme_primary_color_light" type="text" value="<?php echo esc_attr($options['op_theme_primary_color_light']); ?>" />
				</label>
			</div>

			<div class="ac-grid__item ac-grid__item--span-2">
				<label for="acautoloan-op_theme_primary_color_text_inverse">
					<?php _e('op_theme_primary_color_text_inverse', 'fc-auto-loan-calculator'); ?> (#fff):
					<input id="acautoloan-op_theme_primary_color_text_inverse" name="acautoloan-op_theme_primary_color_text_inverse" type="text" value="<?php echo esc_attr($options['op_theme_primary_color_text_inverse']); ?>" />
				</label>
			</div>

			<div class="ac-grid__item ac-grid__item--span-2">
				<label for="acautoloan-op_theme_background_color_disabled">
					<?php _e('op_theme_background_color_disabled', 'fc-auto-loan-calculator'); ?> (#efefef):
					<input id="acautoloan-op_theme_background_color_disabled" name="acautoloan-op_theme_background_color_disabled" type="text" value="<?php echo esc_attr($options['op_theme_background_color_disabled']); ?>" />
				</label>
			</div>

			<div class="ac-grid__item ac-grid__item--span-2">
				<label for="acautoloan-op_theme_background_calculator_color">
					<?php _e('op_theme_background_calculator_color', 'fc-auto-loan-calculator'); ?> (#fff):
					<input id="acautoloan-op_theme_background_calculator_color" name="acautoloan-op_theme_background_calculator_color" type="text" value="<?php echo esc_attr($options['op_theme_background_calculator_color']); ?>" />
				</label>
			</div>

			<div class="ac-grid__item ac-grid__item--span-2">
				<label for="acautoloan-op_theme_background_modal_color">
					<?php _e('op_theme_background_modal_color', 'fc-auto-loan-calculator'); ?> (#fff):
					<input id="acautoloan-op_theme_background_modal_color" name="acautoloan-op_theme_background_modal_color" type="text" value="<?php echo esc_attr($options['op_theme_background_modal_color']); ?>" />
				</label>
			</div>

			<div class="ac-grid__item">
				<label for="acautoloan-op_theme_background_muted">
					<?php _e('op_theme_background_muted', 'fc-auto-loan-calculator'); ?> (#f7f7f7):
					<input id="acautoloan-op_theme_background_muted" name="acautoloan-op_theme_background_muted" type="text" value="<?php echo esc_attr($options['op_theme_background_muted']); ?>" />
				</label>
			</div>
			<div class="ac-grid__item">
				<label for="acautoloan-op_theme_border_color">
					<?php _e('op_theme_border_color', 'fc-auto-loan-calculator'); ?> (#dee2e6):
					<input id="acautoloan-op_theme_border_color" name="acautoloan-op_theme_border_color" type="text" value="<?php echo esc_attr($options['op_theme_border_color']); ?>" />
				</label>
			</div>
			<div class="ac-grid__item">
				<label for="acautoloan-op_theme_text_color">
					<?php _e('op_theme_text_color', 'fc-auto-loan-calculator'); ?> (#333333):
					<input id="acautoloan-op_theme_text_color" name="acautoloan-op_theme_text_color" type="text" value="<?php echo esc_attr($options['op_theme_text_color']); ?>" />
				</label>
			</div>

			<div class="ac-grid__item">
				<label for="acautoloan-op_theme_tooltip_text_color">
					<?php _e('op_theme_tooltip_text_color', 'fc-auto-loan-calculator'); ?> (#fff):
					<input id="acautoloan-op_theme_tooltip_text_color" name="acautoloan-op_theme_tooltip_text_color" type="text" value="<?php echo esc_attr($options['op_theme_tooltip_text_color']); ?>" />
				</label>
			</div>

			<div class="ac-grid__item ac-grid__item--span-2">
				<label for="acautoloan-op_theme_shadow_color">
					<?php _e('op_theme_shadow_color', 'fc-auto-loan-calculator'); ?> (rgba(0, 0, 0, 0.1)):
					<input id="acautoloan-op_theme_shadow_color" name="acautoloan-op_theme_shadow_color" type="text" value="<?php echo esc_attr($options['op_theme_shadow_color']); ?>" />
				</label>
			</div>

		</div>

		<div class="ac-grid">
			<div class="ac-grid__item">
				<label for="acautoloan-op_theme_primary_font_family_stack">
					<?php _e('op_theme_primary_font_family_stack', 'fc-auto-loan-calculator'); ?>:
					<input id="acautoloan-op_theme_primary_font_family_stack" name="acautoloan-op_theme_primary_font_family_stack" type="text" value="<?php echo esc_attr($options['op_theme_primary_font_family_stack']); ?>" />
				</label>
			</div>
			<div class="ac-grid__item">
				<label for="acautoloan-op_theme_mono_font_family_stack">
					<?php _e('op_theme_mono_font_family_stack', 'fc-auto-loan-calculator'); ?>:
					<input id="acautoloan-op_theme_mono_font_family_stack" name="acautoloan-op_theme_mono_font_family_stack" type="text" value="<?php echo esc_attr($options['op_theme_mono_font_family_stack']); ?>" />
				</label>
			</div>
		</div>

		<!-- end 2 column -->

		<hr>

		<p class="ac-note">
			<?php _e('You may tweak the minimum and maximum widths.', 'fc-auto-loan-calculator'); ?>
			<br>
			<span class="small"><?php _e('("px", "rem", and "em" units accepted.)', 'fc-auto-loan-calculator'); ?></span>
		</p>

		<!-- 2 column -->
		<div class="ac-grid">

			<div class="ac-grid__item">
				<label for="acautoloan-op_calculator_min_width_tiny">
					<?php _e('op_calculator_min_width_tiny', 'fc-auto-loan-calculator'); ?>:
					<input id="acautoloan-op_calculator_min_width_tiny" name="acautoloan-op_calculator_min_width_tiny" type="text" value="<?php echo esc_attr($options['op_calculator_min_width_tiny']); ?>" />
				</label>
			</div>

			<div class="ac-grid__item">
				<label for="acautoloan-op_calculator_max_width_tiny">
					<?php _e('op_calculator_max_width_tiny', 'fc-auto-loan-calculator'); ?>:
					<input id="acautoloan-op_calculator_max_width_tiny" name="acautoloan-op_calculator_max_width_tiny" type="text" value="<?php echo esc_attr($options['op_calculator_max_width_tiny']); ?>" />
				</label>
			</div>

			<div class="ac-grid__item">
				<label for="acautoloan-op_calculator_min_width_small">
					<?php _e('op_calculator_min_width_small', 'fc-auto-loan-calculator'); ?>:
					<input id="acautoloan-op_calculator_min_width_small" name="acautoloan-op_calculator_min_width_small" type="text" value="<?php echo esc_attr($options['op_calculator_min_width_small']); ?>" />
				</label>
			</div>

			<div class="ac-grid__item">
				<label for="acautoloan-op_calculator_max_width_small">
					<?php _e('op_calculator_max_width_small', 'fc-auto-loan-calculator'); ?>:
					<input id="acautoloan-op_calculator_max_width_small" name="acautoloan-op_calculator_max_width_small" type="text" value="<?php echo esc_attr($options['op_calculator_max_width_small']); ?>" />
				</label>
			</div>

			<div class="ac-grid__item">
				<label for="acautoloan-op_calculator_min_width_medium">
					<?php _e('op_calculator_min_width_medium', 'fc-auto-loan-calculator'); ?>:
					<input id="acautoloan-op_calculator_min_width_medium" name="acautoloan-op_calculator_min_width_medium" type="text" value="<?php echo esc_attr($options['op_calculator_min_width_medium']); ?>" />
				</label>
			</div>

			<div class="ac-grid__item">
				<label for="acautoloan-op_calculator_max_width_medium">
					<?php _e('op_calculator_max_width_medium', 'fc-auto-loan-calculator'); ?>:
					<input id="acautoloan-op_calculator_max_width_medium" name="acautoloan-op_calculator_max_width_medium" type="text" value="<?php echo esc_attr($options['op_calculator_max_width_medium']); ?>" />
				</label>
			</div>

			<div class="ac-grid__item">
				<label for="acautoloan-op_calculator_min_width_large">
					<?php _e('op_calculator_min_width_large', 'fc-auto-loan-calculator'); ?>:
					<input id="acautoloan-op_calculator_min_width_large" name="acautoloan-op_calculator_min_width_large" type="text" value="<?php echo esc_attr($options['op_calculator_min_width_large']); ?>" />
				</label>
			</div>

			<div class="ac-grid__item">
				<label for="acautoloan-op_calculator_max_width_large">
					<?php _e('op_calculator_max_width_large', 'fc-auto-loan-calculator'); ?>:
					<input id="acautoloan-op_calculator_max_width_large" name="acautoloan-op_calculator_max_width_large" type="text" value="<?php echo esc_attr($options['op_calculator_max_width_large']); ?>" />
				</label>
			</div>

		</div>
		<!-- end 2 column -->

	</div>

	<input type="hidden" id="acautoloan_opts" name="acautoloan_opts" value="<?php echo wp_create_nonce('fc_options'); ?>" />
