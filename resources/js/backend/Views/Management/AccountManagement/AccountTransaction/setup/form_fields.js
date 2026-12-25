/**
 * Form Fields Configuration
 * Auto-generated — edit data_list / class / is_visible as needed.
 */

export default [
	{
		name: "voucher_no",
		label: "Enter Voucher No",
		type: "text",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "voucher_int_no",
		label: "Enter Voucher Int No",
		type: "number",
		step: "1",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "auto_voucher",
		label: "Select Auto Voucher",
		type: "select",
		multiple: false,
		data_list: [
			{ label: "Yes", value: "1" },
			{ label: "No", value: "0" },
		],
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "amount",
		label: "Enter Amount",
		type: "number",
		step: "0.01",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "comments",
		label: "Enter Comments",
		type: "text",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "trans_date",
		label: "Enter Trans Date",
		type: "date",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "trans_type",
		label: "Select Trans Type",
		type: "select",
		label: "Select Trans Type",
		multiple: false,
		data_list: [
			{ label: "Payment", value: "payment" },
			{ label: "Receive", value: "receive" },
			{ label: "Journal_voucher", value: "journal_voucher" },
		],
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "valid",
		label: "Select Valid",
		type: "select",
		multiple: false,
		data_list: [
			{ label: "Yes", value: "1" },
			{ label: "No", value: "0" },
		],
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
];
