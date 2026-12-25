/**
 * Form Fields Configuration
 * Auto-generated — edit data_list / class / is_visible as needed.
 */

export default [
	{
		name: "ticket_no",
		label: "Enter Ticket No",
		type: "text",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "support_taken_by",
		label: "Select Support Taken By",
		type: "select",
		multiple: false,
		api_end_point: "users",
		data_list: [],
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "subject",
		label: "Enter Subject",
		type: "text",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "attachment",
		label: "Upload Attachment",
		type: "file",
		multiple: false,
		accept: "image/*,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "ticket_status",
		label: "Select Ticket Status",
		type: "select",
		label: "Select Ticket Status",
		multiple: false,
		data_list: [
			{ label: "Pending", value: "pending" },
			{ label: "In_progress", value: "in_progress" },
			{ label: "Solved", value: "solved" },
			{ label: "Rejected", value: "rejected" },
			{ label: "On_hold", value: "on_hold" },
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
