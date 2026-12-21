/**
 * Form Fields Configuration – Attribute
 * Standard fields only; options are handled by the repeater in Form.vue
 */

export default [
	{
		name: "name",
		label: "Attribute Name",
		type: "text",
		placeholder: "e.g. Color, Size, Material",
		value: "",
		is_visible: true,
		class: "col-md-8",
	},
	{
		name: "is_active",
		label: "Is Active",
		type: "select",
		multiple: false,
		data_list: [
			{ label: "Yes", value: "yes" },
			{ label: "No",  value: "no"  },
		],
		value: "yes",
		is_visible: true,
		class: "col-md-4",
	},
	{
		name: "description",
		label: "Description",
		type: "textarea",
		rows: 2,
		placeholder: "Brief description of this attribute group",
		value: "",
		is_visible: true,
		class: "col-md-9",
	},
	{
		name: "display_order",
		label: "Display Order",
		type: "number",
		step: "1",
		placeholder: "1",
		value: "1",
		is_visible: true,
		class: "col-md-3",
	},
];
