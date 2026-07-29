<?php
/**
 * Enum of resource types.
 *
 * @package HTTP103\Resources
 */

namespace HTTP103\Resources;

enum Type: string {
	case STYLE = 'style';

	case SCRIPT = 'script';
}
