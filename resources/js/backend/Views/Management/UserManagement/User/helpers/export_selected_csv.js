import export_selected_csv from "@/shared/helpers/export_selected_csv";
import setup from "../setup";
import { store } from "../store";

export default (rows) => export_selected_csv.call({ setup, clear_selected: () => store().clear_selected() }, rows);
