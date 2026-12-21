/**
 * Form Fields Configuration – ProductCategory
 */

export default [
	{
		name: "category_name",
		label: "Category Name",
		type: "text",
		placeholder: "e.g. Clothing, Electronics, Food",
		value: "",
		is_visible: true,
		class: "col-md-8",
	},
	{
		name: "display_order",
		label: "Display Order",
		type: "number",
		step: "1",
		placeholder: "1",
		value: "",
		is_visible: true,
		class: "col-md-4",
	},
	{
		name: "parent_category_id",
		label: "Parent Category",
		type: "select",
		multiple: false,
		data_list: [],          // populated dynamically in Form.vue
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "category_image",
		label: "Category Image",
		type: "file",
		multiple: false,
		accept: "image/*",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "description",
		label: "Description",
		type: "textarea",
		rows: 3,
		placeholder: "Short description of this category",
		value: "",
		is_visible: true,
		class: "col-md-12",
	},
];
