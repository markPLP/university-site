import './index.scss';
import { useSelect } from '@wordpress/data';
import { useState, useEffect } from 'react';
import apiFetch from '@wordpress/api-fetch';

wp.blocks.registerBlockType('ourplugin/featured-professor', {
  title: 'Professor Callout',
  description:
    'Include a short description and link to a professor of your choice',
  icon: 'welcome-learn-more',
  category: 'common',
  attributes: {
    profId: { type: 'string' },
  },
  edit: EditComponent,
  save: function () {
    return null;
  },
});

function EditComponent(props) {
  const [thePreview, setThePreview] = useState('');

  useEffect(() => {
    // if not empty show the professor
    // if empty show nothing
    if (props.attributes.profId) {
      updateTheMeta();
      async function go() {
        const response = await apiFetch({
          path: `/featuredProfessor/v1/getHTML?profId=${props.attributes.profId}`,
          method: 'GET',
        });
        console.log('response', response);

        setThePreview(response);
      }
      go();
    }
  }, [props.attributes.profId]);

  // update meta when the block is removed
  useEffect(() => {
    // cleanup function
    return () => {
      updateTheMeta();
    };
  }, []);

  // To update the meta, we can use a WordPress JavaScript tool that will be available on the global scope.
  // updateTheMeta function will get all the blocks on the page and filter out the blocks that are of the type ourplugin/featured-professor.
  function updateTheMeta() {
    // const profsForMetas = wp.data.select('core/block-editor').getBlocks();
    // console.log('pro', profsForMetas);
    // profsForMeta for multiple professors blocks - !IMPORTANT
    // get all blocks and filter with the name 'ourplugin/featured-professor'
    const profsForMeta = [
      ...new Set(
        wp.data
          .select('core/block-editor')
          .getBlocks()
          .filter((x) => x.name == 'ourplugin/featured-professor')
          .map((x) => x.attributes.profId)
      ),
    ];
    console.log('profsForMeta new set', profsForMeta);
    // USE SET for cleaner code
    // wp.data
    //   .select('core/block-editor')
    //   .getBlocks()
    //   .filter((x) => x.name == 'ourplugin/featured-professor')
    //   .map((x) => x.attributes.profId)
    //   // remove duplicates of the professor id
    //   // x - current value, index - current index, arr - the array
    //   .filter((x, index, arr) => {
    //     return arr.indexOf(x) == index; // Remove duplicates
    //   });

    // update wordpress data store in JS memory
    // go to php and register the new custom meta name so we can save it in the database
    wp.data
      .dispatch('core/editor')
      .editPost({ meta: { featuredprofessor: profsForMeta } });
  }

  // allProfs is an array of all the professors in the database
  const allProfs = useSelect((select) => {
    // from Data API wp.data.select("core").getEntityRecords("postType", "professor", {per_page: -1})
    return select('core').getEntityRecords('postType', 'professor', {
      per_page: -1,
    });
  });

  if (allProfs == undefined) return <p>Loading...</p>;

  return (
    <div className="featured-professor-wrapper">
      <div className="professor-select-container">
        <select
          value={props.attributes.profId || ''}
          onChange={(e) => props.setAttributes({ profId: e.target.value })}
        >
          <option value="">{'Select a professor'}</option>
          {allProfs.map((prof) => (
            <option
              key={prof.id}
              value={prof.id}
              selected={props.attributes.profId == prof.id}
            >
              {prof.title.rendered}
            </option>
          ))}
        </select>
      </div>
      <div dangerouslySetInnerHTML={{ __html: thePreview }}></div>
    </div>
  );
}
