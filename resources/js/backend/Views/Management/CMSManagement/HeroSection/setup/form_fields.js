export default [
	// ── Always visible ──────────────────────────────────────────────
	{
		name: "type",
		label: "Hero Type",
		type: "select",
		value: "image",
		data_list: [
			{ label: "🖼  Image", value: "image" },
			{ label: "▶  Video (YouTube)", value: "video" },
		],
		is_visible: true,
		show_for: null,
		class: "col-md-12",
	},

	// ── Image-only fields ────────────────────────────────────────────
	{
		name: "heading",
		label: "Heading",
		type: "text",
		placeholder: "e.g. গরম গরম খাবার",
		value: "",
		is_visible: true,
		show_for: "image",
		class: "col-md-6",
	},
	{
		name: "subheading",
		label: "Sub-heading",
		type: "text",
		placeholder: "e.g. দোরগোড়ায় পৌঁছে দিই!",
		value: "",
		is_visible: true,
		show_for: "image",
		class: "col-md-6",
	},
	{
		name: "background_image",
		label: "Background Image",
		type: "file",
		multiple: false,
		accept: "image/*",
		value: "",
		is_visible: true,
		show_for: "image",
		class: "col-md-6",
	},
	{
		name: "description",
		label: "Description / Badges (one item per line after the first line)",
		type: "textarea",
		rows: 4,
		value: "",
		is_visible: true,
		show_for: "image",
		class: "col-md-12",
	},

	// ── Video-only fields ────────────────────────────────────────────
	{
		name: "video_url",
		label: "YouTube Video URL",
		type: "url",
		placeholder: "https://www.youtube.com/watch?v=XXXXXXXXX",
		value: "",
		is_visible: false,   // hidden until Video is selected
		show_for: "video",
		class: "col-md-12",
	},
];
