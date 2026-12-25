/**
 * Form Fields Configuration
 * Auto-generated — edit data_list / class / is_visible as needed.
 */

export default [
	{
		name: "provider_name",
		label: "Enter Provider Name",
		type: "text",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "api_key",
		label: "Enter Api Key",
		type: "text",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "secret_key",
		label: "Enter Secret Key",
		type: "text",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "username",
		label: "Enter Username",
		type: "text",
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
		name: "mode",
		label: "Select Mode",
		type: "select",
		label: "Select Mode",
		multiple: false,
		data_list: [
			{ label: "Live", value: "live" },
			{ label: "Sandbox", value: "sandbox" },
		],
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
];
