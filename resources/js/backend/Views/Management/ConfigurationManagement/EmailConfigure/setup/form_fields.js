/**
 * Form Fields Configuration
 * Auto-generated — edit data_list / class / is_visible as needed.
 */

export default [
	{
		name: "host",
		label: "Enter Host",
		type: "text",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "port",
		label: "Enter Port",
		type: "number",
		step: "1",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "email",
		label: "Enter Email",
		type: "email",
		placeholder: "example@domain.com",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "password",
		label: "Enter Password",
		type: "password",
		autocomplete: "new-password",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "mail_from_name",
		label: "Enter Mail From Name",
		type: "text",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "mail_from_email",
		label: "Enter Mail From Email",
		type: "email",
		placeholder: "example@domain.com",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "encryption",
		label: "Select Encryption",
		type: "select",
		label: "Select Encryption",
		multiple: false,
		data_list: [
			{ label: "None", value: "none" },
			{ label: "Tls", value: "tls" },
			{ label: "Ssl", value: "ssl" },
		],
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
];
