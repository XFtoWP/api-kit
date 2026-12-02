<?php

namespace Kolakube\APIKit\XF\Api\Controller;

class Index extends XFCP_Index
{
	public function actionGet()
	{
		$reply = parent::actionGet();

		if ($reply instanceof \XF\Api\Mvc\Reply\ApiResult)
		{
			$result = $reply->getApiResult();

			if ($result instanceof \XF\Api\Result\ArrayResult)
			{
				$addOns = \XF::app()->container('addon.cache');
				$data = $result->getResult();
				$data['api_kit'] = [
					'version_id' => $addOns['Kolakube/APIKit'] ?? null,
					'post_sorts' => ['reaction_score']
				];

				$result->setResult($data);
			}
		}

		return $reply;
	}
}
