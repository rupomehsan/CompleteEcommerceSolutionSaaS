/**
 * Form Fields Configuration
 * Auto-generated — edit data_list / class / is_visible as needed.
 */

export default [
	{
		name: "name",
		label: "Enter Name",
		type: "text",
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
		name: "phone",
		label: "Enter Phone",
		type: "tel",
		placeholder: "+1 (555) 000-0000",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "company_name",
		label: "Enter Company Name",
		type: "text",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "serve_status",
		label: "Select Serve Status",
		type: "select",
		label: "Select Serve Status",
		multiple: false,
		data_list: [
			{ label: "Not_served", value: "not_served" },
			{ label: "Served", value: "served" },
		],
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "message",
		label: "Enter Message",
		type: "textarea",
		rows: 4,
		value: "",
		is_visible: true,
		class: "col-md-12",
	},
];
