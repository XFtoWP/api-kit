<?php

namespace Kolakube\APIKit\XF\ControllerPlugin;

class Thread extends XFCP_Thread
{
	public function getAvailablePostListSortOptions(\XF\Entity\Thread $thread): array
	{
		$options = parent::getAvailablePostListSortOptions($thread);

		if (\XF::app() instanceof \XF\Api\App && !isset($options['reaction_score']))
		{
			$options['reaction_score'] = [
				['reaction_score', 'DESC'],
				['position', 'ASC']
			];
		}

		return $options;
	}
}
