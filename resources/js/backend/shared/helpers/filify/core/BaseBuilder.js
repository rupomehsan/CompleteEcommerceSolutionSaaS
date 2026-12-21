"use strict";
// Object.defineProperty(exports, "__esModule", { value: true });
var BaseBuilder = /** @class */ (function () {
    function BaseBuilder() {
    }
    BaseBuilder.prototype.exportFile = function (dataType, fileName, data) {
        if (window.navigator.msSaveOrOpenBlob) {
            var blob = new Blob([data]);
            window.navigator.msSaveOrOpenBlob(blob, fileName);
        }
        else {
            // A Blob, not a data: URL: browsers refuse data: downloads above about 2 MB.
            // The BOM makes Excel read Bangla correctly.
            var url = URL.createObjectURL(new Blob(["\uFEFF" + data], { type: "text/" + dataType + ";charset=utf-8" }));
            var link = document.createElement("a");
            link.setAttribute("href", url);
            link.setAttribute("download", fileName);
            document.body.appendChild(link);
            link.click();
            link.remove();
            setTimeout(function () { URL.revokeObjectURL(url); }, 10000);
        }
    };
    return BaseBuilder;
}());
// exports.default = BaseBuilder;
export default BaseBuilder;
