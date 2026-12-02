<?php

namespace Kolakube\APIKit\XF\Entity;

class Post extends XFCP_Post
{
	protected function setupApiResultData(
		\XF\Api\Result\EntityResult $result, $verbosity = self::VERBOSITY_NORMAL, array $options = []
	)
	{
		parent::setupApiResultData($result, $verbosity, $options);

		if ($this->reactions)
		{
			$result->api_kit = [
				'reactions' => \Kolakube\APIKit\Reactions::summary($this->reactions),
				'reaction_users' => \Kolakube\APIKit\Reactions::users($this->reaction_users)
			];
		}
	}
}
