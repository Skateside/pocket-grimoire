import {
    VERSION,
} from "../constants/version.js";
import {
    lookupOne,
} from "../utils/elements.js";
import {
    supplant,
} from "../utils/strings.js";

// Populate the version number.
const element = lookupOne("#version");
element.textContent = supplant(element.textContent, [VERSION]);
