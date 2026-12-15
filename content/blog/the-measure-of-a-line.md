---
title: "The measure of a line"
description: "A sample note on how wide a line of text should be, and why the answer is a length, not a layout."
date: "2026-12-08"
tags:
  - typography
  - reading
sample: true
---

This is sample writing. It stands in for a real note: there is no client here, and nothing in it is a claim about anyone's work or employer. It is about the width of a line, which is a better subject than it sounds.

A page can be handsome and still be hard to read. The usual reason is the measure. A line that runs the full width of a monitor asks the eye to travel a long way and then find the start of the next one. It will, for a sentence or two. By the third paragraph it is tired, and the thought has leaked out of the gap.

## A length, not a width

Books settled this a long time ago. A comfortable line of prose is about sixty-six characters, give or take. Not a column in a layout grid. A length, counted in the letters themselves, so it stays honest when the type changes size.

> A line you can hold in one glance is a line you can come back to.

That is the whole trick. The `ch` unit is the width of the zero in the current font, which is close enough to an average character that `66ch` is a measure you can say out loud. It also moves with the font. Set the same column in a monospace face and the line holds about the same number of characters, instead of suddenly fitting twice as many.

## What the page owes you

A reading page owes a few things, and none of them are decoration:

- A measure you can return to after a distraction
- Type the site already uses, rather than a third face brought in for the article
- Room to turn the chrome off when it gets in the way

### The control

The last one is easy to skip. A progress mark is useful on a long note and irritating on a short one, and only the reader knows which this is. The control belongs to them, and it should remember.

| Measure | What it feels like |
| --- | --- |
| 45 characters | A poem, or a phone gripped too hard |
| 66 characters | A book |
| 100 characters | A spreadsheet that learned to talk |

## The dull rule

The rule in CSS is almost dull, which is the point:

```css
.reading-body {
  max-width: 66ch;
}
```

Sixty-six is not sacred. Forty-five is right for a caption. Ninety can work for a reference, where you are scanning rather than following a voice. The mistake is letting the viewport decide.

![Sample figure. The social card for this site, standing in so this sample has an image. It is not a project screenshot.](/images/og.png)

*Sample figure. The social card, used only so this placeholder post has an image to render.*

If you want the specification rather than the opinion, the [`ch` unit is documented at MDN](https://developer.mozilla.org/en-US/docs/Web/CSS/length). The companion note, [A spinner for the margin](/blog/a-spinner-for-the-margin), is about the mark in the margin that tells you how far you have come, and how to send it away.
