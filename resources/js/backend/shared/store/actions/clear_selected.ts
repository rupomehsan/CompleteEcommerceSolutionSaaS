async function clear_selected() {
    this.item_selected = {};
    // Empty in place so components holding a reference to the array update too.
    if (Array.isArray(this.selected)) {
        this.selected.splice(0, this.selected.length);
    }
}

export default clear_selected;
