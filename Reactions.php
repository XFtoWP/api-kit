<?php

namespace Kolakube\APIKit;

class Reactions
{
	/**
	 * Reaction counts on a piece of content, most used first, with each reaction's
	 * title and its native emoji or image URL.
	 */
	public static function summary(array $counts): array
	{
		$app = \XF::app();
		$reactions = $app->container('reactions');
		$emoji = $app->stringFormatter()->getEmojiFormatter();
		$order = array_flip(array_keys($reactions));
		$summary = [];

		foreach ($counts AS $reactionId => $count)
		{
			if (!isset($reactions[$reactionId]) || $count < 1)
			{
				continue;
			}

			$reaction = $reactions[$reactionId];
			$image = $reaction['image_url'] ?? '';

			$summary[] = [
				'reaction_id' => (int) $reactionId,
				'title' => \XF::phrase('reaction_title.' . $reactionId)->render('raw'),
				'emoji' => $reaction['emoji_shortname'] ? $emoji->formatShortnameToEmoji($reaction['emoji_shortname']) : '',
				'image_url' => $image ? \XF::canonicalizeUrl($image) : '',
				'count' => (int) $count,
				'order' => $order[$reactionId]
			];
		}

		usort($summary, function ($a, $b)
		{
			return [$b['count'], $a['order']] <=> [$a['count'], $b['order']];
		});

		foreach ($summary AS &$reaction)
		{
			unset($reaction['order']);
		}

		unset($reaction);

		return $summary;
	}

	/**
	 * The latest members to react, as XenForo keeps them for the "Name, Name and others" line.
	 */
	public static function users(array $users): array
	{
		$list = [];

		foreach ($users AS $user)
		{
			$list[] = [
				'user_id' => (int) ($user['user_id'] ?? 0),
				'username' => (string) ($user['username'] ?? ''),
				'reaction_id' => (int) ($user['reaction_id'] ?? 0)
			];
		}

		return $list;
	}
}
